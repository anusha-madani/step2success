<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Resume - {{ $data['name'] ?? 'User' }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; line-height: 1.5; color: #333; margin: 0; padding: 0; }
        .header { background-color: #0d6efd; color: white; padding: 30px; text-align: center; }
        .header h1 { margin: 0; text-transform: uppercase; letter-spacing: 2px; }
        .contact-info { margin-top: 10px; font-size: 14px; }
        
        .container { padding: 30px; }
        .photo { width: 100px; height: 100px; border-radius: 50%; border: 3px solid #fff; margin-bottom: 10px; }
        
        .section-title { color: #0d6efd; border-bottom: 2px solid #0d6efd; padding-bottom: 5px; margin-top: 25px; text-transform: uppercase; font-size: 18px; font-weight: bold; }
        
        .content-box { margin-top: 10px; }
        .item { margin-bottom: 15px; }
        .item-title { font-weight: bold; color: #222; }
        .item-sub { font-style: italic; color: #666; font-size: 14px; }
        
        .grid { width: 100%; }
        .col { width: 50%; vertical-align: top; }
        
        p { margin: 5px 0; white-space: pre-line; } /* pre-line handle karega textarea ki new lines ko */
    </style>
</head>
<body>

    <div class="header">
        @if(isset($data['photo']))
            <img src="{{ public_path('storage/' . $data['photo']) }}" class="photo">
        @endif
        <h1>{{ $data['name'] ?? 'Your Name' }}</h1>
        <div class="contact-info">
            {{ $data['email'] ?? '' }} | {{ $data['phone'] ?? '' }}<br>
            {{ $data['address'] ?? '' }}
        </div>
    </div>

    <div class="container">
        
        <div class="section-title">Education & Certificates</div>
        <div class="content-box">
            @if(isset($data['education']) && is_array($data['education']))
                @foreach($data['education'] as $key => $edu)
                    <div class="item">
                        <div class="item-title">{{ $edu }}</div>
                        <div class="item-sub">{{ $data['courses'][$key] ?? '' }}</div>
                    </div>
                @endforeach
            @endif
        </div>

        <table class="grid">
            <tr>
                <td class="col">
                    <div class="section-title">Professional Skills</div>
                    <p>{{ $data['skills'] ?? 'N/A' }}</p>
                </td>
                <td class="col" style="padding-left: 20px;">
                    <div class="section-title">Languages</div>
                    <p>{{ $data['languages'] ?? 'N/A' }}</p>
                </td>
            </tr>
        </table>

        <div class="section-title">Projects</div>
        <div class="content-box">
            <p>{{ $data['projects'] ?? 'N/A' }}</p>
        </div>

        <div class="section-title">Work Experience</div>
        <div class="content-box">
            <p>{{ $data['experience'] ?? 'N/A' }}</p>
        </div>

    </div>

</body>
</html>