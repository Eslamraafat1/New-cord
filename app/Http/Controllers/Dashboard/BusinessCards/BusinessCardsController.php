<?php

namespace App\Http\Controllers\Dashboard\BusinessCards;

use App\Http\Controllers\Controller;
use App\Models\BusinessCard;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BusinessCardsController extends Controller
{
    public function index()
    {
        $cards = BusinessCard::latest()->paginate(10);
        return view('dashboard.business-cards.index', compact('cards'));
    }

    public function create()
    {
        return view('dashboard.business-cards.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'job_title' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'photo' => 'nullable|image|max:3000|mimes:jpeg,png,jpg,gif,svg,webp',
            'address_us' => 'nullable|string',
            'address_eg' => 'nullable|string',
            'address_us_link' => 'nullable|url|max:2000',
            'address_eg_link' => 'nullable|url|max:2000',
        ]);

        $phones = [];
        if ($request->has('phone_number')) {
            foreach ($request->phone_number as $i => $number) {
                if (!empty($number)) {
                    $phones[] = [
                        'country_code' => $request->phone_country[$i] ?? '',
                        'number' => $number,
                    ];
                }
            }
        }
        $data['phones'] = $phones;

        $websites = [];
        if ($request->has('website_url')) {
            foreach ($request->website_url as $i => $url) {
                if (!empty($url)) {
                    $websites[] = [
                        'title' => $request->website_title[$i] ?? '',
                        'url' => $url,
                    ];
                }
            }
        }
        $data['websites'] = $websites;

        // Generate slug from name
        $baseSlug = Str::slug($data['name']);
        $slug = $baseSlug;
        $i = 1;
        while (BusinessCard::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $i;
            $i++;
        }
        $data['slug'] = $slug;

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = 'business_cards/' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/business_cards'), time() . '.' . $file->getClientOriginalExtension());
            $data['photo'] = 'images/' . $filename;
        }

        $card = BusinessCard::create($data);
        return redirect()->route('business-cards.show', $card->id)->with('success', 'Business card created successfully');
    }

    public function show($id)
    {
        $card = BusinessCard::findOrFail($id);
        $vcard = $this->generateVCard($card);
        return view('dashboard.business-cards.show', compact('card', 'vcard'));
    }

    public function edit($id)
    {
        $card = BusinessCard::findOrFail($id);
        return view('dashboard.business-cards.edit', compact('card'));
    }

    public function update(Request $request, $id)
    {
        $card = BusinessCard::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'job_title' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'photo' => 'nullable|image|max:3000|mimes:jpeg,png,jpg,gif,svg,webp',
            'address_us' => 'nullable|string',
            'address_eg' => 'nullable|string',
            'address_us_link' => 'nullable|url|max:2000',
            'address_eg_link' => 'nullable|url|max:2000',
        ]);

        $phones = [];
        if ($request->has('phone_number')) {
            foreach ($request->phone_number as $i => $number) {
                if (!empty($number)) {
                    $phones[] = [
                        'country_code' => $request->phone_country[$i] ?? '',
                        'number' => $number,
                    ];
                }
            }
        }
        $data['phones'] = $phones;

        $websites = [];
        if ($request->has('website_url')) {
            foreach ($request->website_url as $i => $url) {
                if (!empty($url)) {
                    $websites[] = [
                        'title' => $request->website_title[$i] ?? '',
                        'url' => $url,
                    ];
                }
            }
        }
        $data['websites'] = $websites;

        // Update slug if name changed
        if ($card->name !== $data['name']) {
            $baseSlug = Str::slug($data['name']);
            $slug = $baseSlug;
            $i = 1;
            while (BusinessCard::where('slug', $slug)->where('id', '!=', $card->id)->exists()) {
                $slug = $baseSlug . '-' . $i;
                $i++;
            }
            $data['slug'] = $slug;
        }

        if ($request->hasFile('photo')) {
            if ($card->photo && file_exists(public_path($card->photo))) {
                unlink(public_path($card->photo));
            }
            $file = $request->file('photo');
            $filename = 'business_cards/' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/business_cards'), time() . '.' . $file->getClientOriginalExtension());
            $data['photo'] = 'images/' . $filename;
        }

        $card->update($data);
        return redirect()->route('business-cards.show', $card->id)->with('success', 'Business card updated successfully');
    }

    public function destroy($id)
    {
        $card = BusinessCard::findOrFail($id);
        if ($card->photo && file_exists(public_path($card->photo))) {
            unlink(public_path($card->photo));
        }
        $card->delete();
        return redirect()->route('business-cards.index')->with('success', 'Business card deleted successfully');
    }

    public function downloadVCard($id)
    {
        $card = BusinessCard::findOrFail($id);
        $vcard = $this->generateVCard($card);
        $filename = str_replace(' ', '_', $card->name) . '.vcf';
        return response($vcard)
            ->header('Content-Type', 'text/vcard')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    private function generateVCard(BusinessCard $card): string
    {
        $nameParts = explode(' ', $card->name, 2);
        $firstName = $nameParts[0];
        $lastName = $nameParts[1] ?? '';

        $lines = [];
        $lines[] = 'BEGIN:VCARD';
        $lines[] = 'VERSION:3.0';
        $lines[] = 'PRODID:-//Cord Digital//Business Card//EN';
        $lines[] = 'FN:' . $card->name;
        $lines[] = 'N:' . $lastName . ';' . $firstName . ';;;';

        if ($card->job_title) {
            $lines[] = 'TITLE:' . $card->job_title;
        }
        if ($card->company) {
            $lines[] = 'ORG:' . $card->company;
        }
        if ($card->email) {
            $lines[] = 'EMAIL;TYPE=INTERNET:' . $card->email;
        }

        if ($card->phones) {
            foreach ($card->phones as $phone) {
                $fullNumber = $phone['country_code'] . $phone['number'];
                $lines[] = 'TEL;TYPE=CELL:' . $fullNumber;
            }
        }

        if ($card->address_us) {
            $addr = str_replace(["\r\n", "\n", "\r"], ', ', trim($card->address_us));
            $lines[] = 'ADR;TYPE=WORK:;;' . $addr . ';;;;United States';
        }
        if ($card->address_eg) {
            $addr = str_replace(["\r\n", "\n", "\r"], ', ', trim($card->address_eg));
            $lines[] = 'ADR;TYPE=HOME:;;' . $addr . ';;;;Egypt';
        }

        if ($card->websites) {
            foreach ($card->websites as $website) {
                $lines[] = 'URL:' . $website['url'];
            }
        }

        $lines[] = 'END:VCARD';
        return implode("\r\n", $lines);
    }
}
