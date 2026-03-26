<h2>New Contact Submission</h2>
<p><strong>Name:</strong> {{ $payload['name'] ?? '' }}</p>
<p><strong>Email:</strong> {{ $payload['email'] ?? '' }}</p>
<p><strong>Phone:</strong> {{ $payload['phone'] ?? '' }}</p>
<p><strong>Subject:</strong> {{ $payload['subject'] ?? '' }}</p>
<p><strong>Message:</strong><br>{{ $payload['message'] ?? '' }}</p>
