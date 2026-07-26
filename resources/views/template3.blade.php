<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; line-height: 1.4; color: #333; margin: 0; padding: 0; }
        .top-bar { background: #00b894; height: 12px; width: 100%; }
        .container { padding: 30px; }
        .header { text-align: left; border-bottom: 2px solid #eee; padding-bottom: 15px; }
        h1 { color: #2d3436; margin: 0; font-size: 28px; text-transform: uppercase; }
        .contact-line { color: #636e72; font-size: 12px; margin-top: 5px; }
        .grid-container { width: 100%; margin-top: 20px; }
        .col { width: 48%; vertical-align: top; }
        .section-title { color: #00b894; font-size: 16px; font-weight: bold; border-bottom: 1px solid #dfe6e9; margin: 20px 0 10px 0; padding-bottom: 3px; }
        p { font-size: 13px; margin: 5px 0; }
        ul { padding-left: 15px; margin: 5px 0; }
        li { font-size: 13px; }
    </style>
</head>
<body>
    <div class="top-bar"></div>
    <div class="container">
        <div class="header">
            <h1>{{ $data['name'] }}</h1>
            <div class="contact-line">
                {{ $data['email'] }} | {{ $data['phone'] }}<br>
                {{ $data['address'] }}
            </div>
        </div>

        <table class="grid-container" cellspacing="0" cellpadding="0">
            <tr>
                <td class="col">
                    <div class="section-title">EDUCATION</div>
                    @if(is_array($data['education']))
                        @foreach($data['education'] as $edu) <p>• {{ $edu }}</p> @endforeach
                    @else <p>{{ $data['education'] }}</p> @endif

                    <div class="section-title">PROFESSIONAL SKILLS</div>
                    @if(is_array($data['skills']))
                        @foreach($data['skills'] as $skill) <p>• {{ $skill }}</p> @endforeach
                    @else <p>{{ $data['skills'] }}</p> @endif

                    <div class="section-title">LANGUAGES</div>
                    <p>{{ $data['languages'] }}</p>
                </td>
                <td width="4%"></td>
                <td class="col">
                    <div class="section-title">PROJECTS</div>
                    @if(is_array($data['projects']))
                        @foreach($data['projects'] as $project) <p>• {{ $project }}</p> @endforeach
                    @else <p>{{ $data['projects'] }}</p> @endif

                    <div class="section-title">WORK EXPERIENCE</div>
                    @if(is_array($data['experience']))
                        @foreach($data['experience'] as $exp) <p>• {{ $exp }}</p> @endforeach
                    @else <p>{{ $data['experience'] }}</p> @endif
                </td>
            </tr>
        </table>
    </div>
</body>
</html>