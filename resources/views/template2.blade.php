<style>
    body { font-family: 'Helvetica', sans-serif; color: #333; }
    .sidebar { background: #2d3436; color: white; padding: 30px; width: 35%; float: left; min-height: 100vh; }
    .main-content { width: 65%; float: left; padding: 30px; }
    .header-name { font-size: 28px; font-weight: bold; text-transform: uppercase; border-bottom: 2px solid #fab1a0; padding-bottom: 10px; }
    .section-title { color: #2d3436; border-left: 5px solid #fab1a0; padding-left: 10px; margin-top: 25px; font-size: 18px; font-weight: bold; }
    .contact-info { font-size: 13px; margin-top: 20px; line-height: 1.6; }
</style>

<div class="sidebar">
    @if($data['photo'])
        <img src="{{ public_path('storage/'.$data['photo']) }}" style="width: 150px; height: 150px; border-radius: 50%; border: 3px solid #fab1a0;">
    @endif
    <div class="contact-info">
        <p><strong>Email:</strong><br>{{ $data['email'] }}</p>
        <p><strong>Phone:</strong><br>{{ $data['phone'] }}</p>
        <p><strong>Address:</strong><br>{{ $data['address'] }}</p>
    </div>
</div>

<div class="main-content">
    <div class="header-name">{{ $data['name'] }}</div>
    
  <div class="section-title">EDUCATION</div>
@if(is_array($data['education']))
    @foreach($data['education'] as $edu)
        <p>{{ $edu }}</p>
    @endforeach
@else
    <p>{{ $data['education'] }}</p>
@endif

    <div class="section-title">SKILLS & LANGUAGES</div>
    <p><strong>Skills:</strong> {{ $data['skills'] }}</p>
    <p><strong>Languages:</strong> {{ $data['languages'] }}</p>

  <div class="section-title">WORK EXPERIENCE</div>
@if(is_array($data['experience']))
    @foreach($data['experience'] as $exp)
        <p>{{ $exp }}</p>
    @endforeach
@else
    <p>{{ $data['experience'] }}</p>
@endif


<div class="section-title">PROJECTS</div>
@if(is_array($data['projects']))
    @foreach($data['projects'] as $project)
        <p>{{ $project }}</p>
    @endforeach
@else
    <p>{{ $data['projects'] }}</p>
@endif
</div>