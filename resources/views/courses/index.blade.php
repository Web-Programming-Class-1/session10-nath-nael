<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $course['title'] }}</title>

    {{-- hreflang untuk SEO --}}
    <link rel="alternate" href="{{ route('courses', ['lang' => 'id']) }}" hreflang="id" />
    <link rel="alternate" href="{{ route('courses', ['lang' => 'en']) }}" hreflang="en" />

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f8f9fb;
            color: #333;
        }

        nav {
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #eee;
        }

        nav a {
            text-decoration: none;
            color: #444;
            font-size: 16px;
            padding: 6px 12px;
            border-radius: 4px;
            transition: 0.2s;
        }

        nav a:hover {
            background: #ddd;
        }

        h1 {
            margin-top: 10px;
            font-size: 32px;
            color: #1a2a5c;
        }

        p {
            font-size: 16px;
            margin: 8px 0;
        }

        strong {
            color: #000;
        }

        button {
            background: #007bff;
            border: none;
            padding: 10px 16px;
            color: white;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.2s;
            margin-top: 10px;
        }

        button:hover {
            background: #0056b3;
        }

        .course-box {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            max-width: 700px;
        }
    </style>

</head>
<body>

    <nav>
        {{-- Language Switcher --}}
        <a href="{{ route('courses', ['lang' => 'id']) }}"
           @if(app()->getLocale() === 'id') style="font-weight:700; background:#ddd;" @endif>🇮🇩 ID</a>
        |
        <a href="{{ route('courses', ['lang' => 'en']) }}"
           @if(app()->getLocale() === 'en') style="font-weight:700; background:#ddd;" @endif>🇬🇧 EN</a>
    </nav>

    <div class="course-box">

        <h1>{{ $course['title'] }}</h1>
        <p>{{ $course['subtitle'] }}</p>

        <p><strong>{{ __('courses.price_label') }}:</strong> {{ $course['price'] }}</p>

        <p><strong>Duration:</strong> {{ __('courses.duration', ['weeks' => $course['duration_weeks']]) }}</p>

        <p>
            {{-- pluralization --}}
            {{ trans_choice('courses.seats', $seatsCount, ['count' => $seatsCount]) }}
        </p>

        <p>{{ __('courses.welcome', ['name' => $studentName]) }}</p>

        <p>
            {{ trans_choice('courses.students', $studcount, ['count' => $studcount]) }}
        </p>

        <button>{{ __('Enroll now') }}</button>

    </div>

</body>
</html>
