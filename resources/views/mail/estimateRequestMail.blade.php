Name:<br/>{{ $data['name'] }}
<br/><br/>Email:<br/><span style="color:#305ca7">{{ $data['email'] }}</span>
<br/><br/>Address:<br/><span style="color:#305ca7">{{ $data['address'] }}</span>
<br/><br/>Mobile:<br/><span style="color:#305ca7">{{ $data['phone'] }}</span>
<br/><br/>Preferred appointment date:<br/><span style="color:#305ca7">{{ $data['date'] }}</span>
<br/><br/>Preferred appointment time:<br/><span style="color:#305ca7">{{ $data['time'] }}</span>
<br/><br/>Purpose of fence:<br/><span style="color:#305ca7">{{ $data['purpose'] }}</span>
<br/><br/>Fence style or type:<br/><span style="color:#305ca7">{{ $data['type'] }}</span>
<br/><br/>Contact Via:<br/><span style="color:#305ca7">{{ $data['contact_via'] == 1 ? 'Mobile' : 'Email Address' }}</span>
<br/><br/>Comments:<br/><span style="color:#305ca7">{{ $data['comment'] }}</span>
<br/><br/>Created:<br/><span style="color:#305ca7">{{ date("Y-m-d") }}</span>
