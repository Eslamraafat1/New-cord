<div class="pd-share {{ $shareClass ?? '' }}">
    <span class="pd-share__label">{{ $ar ? 'شارك المشروع' : 'Share' }}</span>
    <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener nofollow" aria-label="Facebook"><i class="fab fa-facebook-f" aria-hidden="true"></i></a>
    <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&amp;text={{ $shareTitle }}" target="_blank" rel="noopener nofollow" aria-label="X"><i class="fab fa-x-twitter" aria-hidden="true"></i></a>
    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener nofollow" aria-label="LinkedIn"><i class="fab fa-linkedin-in" aria-hidden="true"></i></a>
    <a href="https://wa.me/?text={{ $shareTitle }}%20{{ $shareUrl }}" target="_blank" rel="noopener nofollow" aria-label="WhatsApp"><i class="fab fa-whatsapp" aria-hidden="true"></i></a>
    <button type="button" data-pd-copy="{{ $pageUrl }}" data-done="{{ $ar ? 'تم نسخ الرابط' : 'Link copied' }}" aria-label="{{ $ar ? 'نسخ الرابط' : 'Copy link' }}"><i class="fas fa-link" aria-hidden="true"></i></button>
</div>
