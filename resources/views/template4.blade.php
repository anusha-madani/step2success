<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; margin: 0; padding: 0; color: #333; }
        .header { background: #f2eed7; padding: 30px; text-align: center; border-bottom: 5px solid #222; }
        h1 { margin: 0; font-size: 32px; color: #222; text-transform: uppercase; letter-spacing: 2px; }
        .contact-info { margin-top: 10px; font-size: 13px; font-weight: bold; }
        
        .main-table { width: 100%; border-collapse: collapse; }
        .sidebar { width: 35%; background: #fff9e6; vertical-align: top; padding: 20px; border-right: 2px solid #FFD700; }
        .content { width: 65%; vertical-align: top; padding: 20px 30px; }
        
        .section-title { border-left: 5px solid #FFD700; padding-left: 10px; margin: 25px 0 15px 0; font-size: 18px; font-weight: bold; color: #222; text-transform: uppercase; }
        .sidebar-title { color: #b8860b; font-size: 15px; font-weight: bold; margin-bottom: 10px; text-decoration: underline; }
        
        p, div { font-size: 13px; margin-bottom: 8px; line-height: 1.5; }
        .item-list { margin-bottom: 15px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>{{ $data['name'] }}</h1>
        <div class="contact-info">
            {{ $data['email'] }} | {{ $data['phone'] }} <br>
            {{ $data['address'] }}
        </div>
    </div>

    <table class="main-table">
        <tr>
            <td class="sidebar">
                <div class="sidebar-title">TECHNICAL SKILLS</div>
                <div class="item-list">
                    @if(is_array($data['skills']))
                        @foreach($data['skills'] as $skill) <div>• {{ $skill }}</div> @endforeach
                    @else <div>{{ $data['skills'] }}</div> @endif
                </div>

                <div class="sidebar-title" style="margin-top: 30px;">LANGUAGES</div>
                <div class="item-list">
                    {{-- Languages check --}}
                    @if(!empty($data['languages']))
                        <p>{{ $data['languages'] }}</p>
                    @else
                        <p>Not Specified</p>
                    @endif
                </div>
            </td>

            <td class="content">
                <div class="section-title">Academic Background</div>
                @if(is_array($data['education']))
                    @foreach($data['education'] as $edu) <p><strong>•</strong> {{ $edu }}</p> @endforeach
                @else <p>{{ $data['education'] }}</p> @endif

                <div class="section-title">Key Projects</div>
                @if(is_array($data['projects']))
                    @foreach($data['projects'] as $project) <p><strong>•</strong> {{ $project }}</p> @endforeach
                @else <p>{{ $data['projects'] }}</p> @endif

                <div class="section-title">Work Experience</div>
                @if(is_array($data['experience']))
                    @foreach($data['experience'] as $exp) <p><strong>•</strong> {{ $exp }}</p> @endforeach
                @else <p>{{ $data['experience'] }}</p> @endif
            </td>
        </tr>
    </table>

</body>
</html>