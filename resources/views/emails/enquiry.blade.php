<h2 style="font-family:Arial,sans-serif;color:#0A2F73;">New Enquiry Received</h2>
<table cellpadding="8" cellspacing="0" border="0" style="font-family:Arial,sans-serif;font-size:14px;border-collapse:collapse;">
    <tr><td><strong>Name</strong></td><td>{{ $enquiry->name }}</td></tr>
    <tr><td><strong>Email</strong></td><td>{{ $enquiry->email ?: '—' }}</td></tr>
    <tr><td><strong>Phone</strong></td><td>{{ $enquiry->phone ?: '—' }}</td></tr>
    <tr><td><strong>Subject</strong></td><td>{{ $enquiry->subject ?: '—' }}</td></tr>
    <tr><td><strong>Message</strong></td><td>{{ $enquiry->message ?: '—' }}</td></tr>
    <tr><td><strong>Source</strong></td><td>{{ $enquiry->source }}</td></tr>
    <tr><td><strong>Page</strong></td><td>{{ $enquiry->page_url }}</td></tr>
</table>
