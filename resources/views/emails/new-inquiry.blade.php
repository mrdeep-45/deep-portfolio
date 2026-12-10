<!doctype html>
<html>
<body style="font-family: Arial, sans-serif; color:#0F1B33; line-height:1.6;">
    <h2 style="margin:0 0 12px;">New project enquiry</h2>
    <p><strong>Name:</strong> {{ $inquiry->name }}<br>
       <strong>Email:</strong> {{ $inquiry->email }}<br>
       <strong>Phone:</strong> {{ $inquiry->phone ?: '—' }}<br>
       <strong>Project type:</strong> {{ $inquiry->project_type ?: '—' }}<br>
       <strong>Budget:</strong> {{ $inquiry->budget ?: '—' }}</p>
    <p style="white-space:pre-line; border-left:3px solid #2F4BFF; padding-left:12px;">{{ $inquiry->message }}</p>
    <p style="color:#55627D; font-size:12px;">Reply to this email to answer {{ $inquiry->name }} directly.</p>
</body>
</html>