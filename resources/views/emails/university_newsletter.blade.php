<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $newsletter->subject }}</title>
</head>
<body style="font-family: Arial, sans-serif; padding: 20px;">

    <h2>{{ $newsletter->subject }}</h2>

    @if($newsletter->body)
        <p>{!! ($newsletter->body) !!}</p>
    @endif

    @if(!empty($data['notices']))
        <h3>📢 Latest Notices</h3>
        <ul>
            @foreach($data['notices'] as $notice)
                <li><strong>{{ $notice->title }}</strong> - {{ \Illuminate\Support\Str::limit($notice->description, 100) }}</li>
            @endforeach
        </ul>
    @endif

    @if(!empty($data['results']))
        <h3>🎓 Recent Results</h3>
        <ul>
            @foreach($data['results'] as $result)
                <li>{{ $result->title }}</li>
            @endforeach
        </ul>
    @endif

    @if(!empty($data['admissions']))
        <h3>🎯 Admissions</h3>
        <ul>
            @foreach($data['admissions'] as $admission)
                <li>{{ $admission->title }}</li>
            @endforeach
        </ul>
    @endif

    {{-- Add more sections like questionBanks, syllabus, notes, etc. --}}

    <hr>
    <p style="font-size: 12px; color: #888;">You are receiving this email because you subscribed to the university newsletter.</p>

</body>
</html>
