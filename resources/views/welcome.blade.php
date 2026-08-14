<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Taylor Otwell</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:ital,opsz,wght@0,6..72,200..500;1,6..72,200..500&display=swap" rel="stylesheet">
    <style>
        :root {
            color-scheme: light dark;
            --bg: #fbfaf7;
            --text: #1c1a17;
            --muted: #57524a;
            --label: #726b60;
            --rule: #e3ded4;
            --link: #1c1a17;
            --link-underline: #c3bbac;
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --bg: #12110f;
                --text: #eae7e0;
                --muted: #b0a99d;
                --label: #9a9287;
                --rule: #2b2823;
                --link: #eae7e0;
                --link-underline: #5c554a;
            }
        }

        * {
            box-sizing: border-box;
        }

        html {
            -webkit-text-size-adjust: 100%;
        }

        body {
            margin: 0;
            padding: 6rem 1.5rem 8rem;
            font-family: "Newsreader", ui-serif, Georgia, "Times New Roman", Times, serif;
            font-optical-sizing: auto;
            font-size: 19px;
            font-weight: 400;
            line-height: 1.7;
            color: var(--text);
            background: var(--bg);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
        }

        main {
            max-width: 34rem;
            margin: 0 auto;
        }

        header {
            display: flex;
            align-items: center;
            gap: 1.75rem;
            margin-bottom: 3.5rem;
        }

        .portrait {
            width: 7.5rem;
            height: 7.5rem;
            flex: none;
            object-fit: cover;
            border-radius: 50%;
            opacity: 0.9;
            filter: sepia(0.12) saturate(0.85) contrast(0.96);
            -webkit-mask-image: radial-gradient(circle, #000 55%, rgba(0, 0, 0, 0.9) 68%, transparent 78%);
            mask-image: radial-gradient(circle, #000 55%, rgba(0, 0, 0, 0.9) 68%, transparent 78%);
        }

        h1 {
            margin: 0;
            font-size: 2.4rem;
            font-weight: 400;
            letter-spacing: -0.015em;
            line-height: 1.15;
        }

        .tagline {
            margin: 0.25rem 0 0;
            font-style: italic;
            font-size: 1.1rem;
            line-height: 1.3;
            color: var(--muted);
            letter-spacing: 0.005em;
        }

        section {
            margin-top: 3rem;
        }

        h2 {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 0 0 1rem;
            font-size: 0.72rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.22em;
            color: var(--label);
        }

        h2::after {
            content: "";
            flex: 1;
            height: 1px;
            background: var(--rule);
        }

        p {
            margin: 0;
        }

        .copy + .copy {
            margin-top: 1.1rem;
        }

        a {
            color: var(--link);
            text-decoration: none;
            border-bottom: 1px solid var(--link-underline);
            padding-bottom: 1px;
            transition: border-color 150ms ease, color 150ms ease;
        }

        a:hover {
            border-color: var(--text);
        }

        .muted {
            color: var(--muted);
        }

        .link-list {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-wrap: wrap;
            align-items: baseline;
        }

        .link-list li {
            margin: 0;
        }

        .link-list li + li::before {
            content: "/";
            display: inline-block;
            margin: 0 0.7rem;
            color: var(--link-underline);
        }

        @media (max-width: 640px) {
            body {
                font-size: 18px;
                padding: 3.5rem 1.5rem 5rem;
            }

            h1 {
                font-size: 2rem;
            }

            header {
                gap: 1.25rem;
            }

            .portrait {
                width: 6rem;
                height: 6rem;
            }

            section {
                margin-top: 2.5rem;
            }
        }
    </style>
</head>
<body>
<main>
    <header>
        <img class="portrait" src="/taylor-portrait.jpg" alt="" width="480" height="480" fetchpriority="high">
        <div>
            <h1>Taylor Otwell</h1>
            <p class="tagline">Creator of Laravel</p>
        </div>
    </header>

    <section>
        <h2>Now</h2>
        <p class="copy">I build Laravel. Most of my days go to the framework and the ecosystem around it &mdash; the tools and services that decide whether a day of programming feels good or not.</p>
        <p class="copy">I stay close to the code, refining products and looking for simpler ways to solve familiar problems.</p>
    </section>

    <section>
        <h2>Investing</h2>
        <p class="copy">I invest in early companies, usually software, usually the kind I would want to use myself.</p>
        <p class="copy">What I look for is hard to fake: founders who know exactly which problem they are solving, and who care how the thing feels in the hand.</p>
    </section>

    <section>
        <h2>Links</h2>
        <ul class="link-list">
            <li><a href="https://laravel.com" target="_blank" rel="noreferrer">Laravel</a></li>
            <li><a href="https://x.com/taylorotwell" target="_blank" rel="noreferrer">X</a></li>
            <li><a href="https://github.com/taylorotwell" target="_blank" rel="noreferrer">GitHub</a></li>
        </ul>
    </section>
</main>
</body>
</html>
