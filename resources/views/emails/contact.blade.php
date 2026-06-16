<p>You received a new message from your portfolio contact form.</p>

<p><strong>Name:</strong> {{ $name }}</p>
<p><strong>Email:</strong> {{ $email }}</p>
<p><strong>Subject:</strong> {{ $contactSubject }}</p>

<p><strong>Message:</strong></p>
<p>{!! nl2br(e($body)) !!}</p>
