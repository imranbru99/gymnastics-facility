@extends('layouts.app')

@section('title', 'Vaultbeam Gymnastics')
@section('meta_description', 'Portland gymnastics with rec classes, team tracks, and timed open gym — enrollments, meets, and invoices in one ERP.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Vaultbeam<br>Gymnastics</h1>
        <p>Portland gymnastics with rec classes, team tracks, and timed open gym — enrollments, meets, and invoices in one ERP.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Enroll in a class</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View gym programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Vaultbeam offers recreational classes, preschool tumbling, competitive team tracks, open gym, birthday parties, and private lessons across metro Portland.</p>
        <div class="grid-3">
            @foreach([
                ['rec-class-enrollment','Rec Class Enrollment','Age groups with skill progressions.','https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1600&q=80'],
                ['competitive-team-track','Competitive Team Track','Practice, meets, and travel dues.','https://images.unsplash.com/photo-1571902943202-507ec2618e8f?auto=format&fit=crop&w=1600&q=80'],
                ['open-gym-block','Open Gym Block','Timed pit and beam sessions.','https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Portland chooses Vaultbeam</h2>
        <p class="lede">A gym that treats class caps, meet travel, and open-gym blocks as one system — not a whiteboard that erases overnight.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Classes with honest caps</h3>
                <p>Waitlists and progressions stay on the athlete record.</p>
            </div>
            <div class="panel">
                <h3>Team tracks that invoice cleanly</h3>
                <p>Meet fees and travel dues share one family account.</p>
            </div>
            <div class="panel">
                <h3>ERP-run open gym</h3>
                <p>Pit time and coach ratios publish before you drive in.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Vaultbeam ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>312</strong> Active athletes</div>
                    <div class="metric"><strong>$54k</strong> Tuition MRR</div>
                    <div class="metric"><strong>18</strong> Team meets</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
