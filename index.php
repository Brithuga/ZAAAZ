<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu de Exercícios</title>
    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(var(--rot, 0deg)); }
            50% { transform: translateY(-12px) rotate(var(--rot, 0deg)); }
        }
        @keyframes pulse-glow {
            0%, 100% { opacity: 0.6; }
            50% { opacity: 1; }
        }
        @keyframes drift {
            0% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(8px, -15px) scale(1.05); }
            66% { transform: translate(-6px, 10px) scale(0.97); }
            100% { transform: translate(0, 0) scale(1); }
        }
        @keyframes warp {
            0%   { border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%; }
            25%  { border-radius: 58% 42% 75% 25% / 76% 46% 54% 24%; }
            50%  { border-radius: 50% 50% 33% 67% / 55% 27% 73% 45%; }
            75%  { border-radius: 33% 67% 58% 42% / 63% 68% 32% 37%; }
            100% { border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%; }
        }
        @keyframes scanline {
            0%   { top: -10%; }
            100% { top: 110%; }
        }
        @keyframes spin-slow {
            from { transform: rotate(0deg); }
            to   { transform: rotate(360deg); }
        }
        @keyframes title-glitch {
            0%, 90%, 100% { transform: skewX(0deg); opacity: 1; }
            92% { transform: skewX(-8deg) translateX(-4px); opacity: 0.8; }
            94% { transform: skewX(6deg) translateX(4px); opacity: 0.9; }
            96% { transform: skewX(0deg); opacity: 1; }
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            background: #0a0010;
            position: relative;
            overflow-x: hidden;
            padding: 2rem 1rem 4rem;
            font-family: sans-serif;
        }

        .bg-stars {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
        }
        .star {
            position: absolute;
            width: 2px; height: 2px;
            background: white;
            border-radius: 50%;
            animation: pulse-glow 3s ease-in-out infinite;
        }

        .floating-orb {
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            animation: drift linear infinite;
            z-index: 0;
            mix-blend-mode: screen;
        }

        .scanline-effect {
            position: fixed;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent, #bb88ff22, #bb88ff44, #bb88ff22, transparent);
            animation: scanline 4s linear infinite;
            pointer-events: none;
            z-index: 10;
        }

        .corner-deco {
            position: fixed;
            width: 60px; height: 60px;
            pointer-events: none;
            z-index: 1;
            opacity: 0.3;
        }

        .title-wrap {
            position: relative;
            z-index: 2;
            text-align: center;
            margin-bottom: 3rem;
        }
        .portal-ring {
            width: 60px; height: 60px;
            border: 1px solid #7744cc44;
            border-top-color: #bb88ff;
            border-radius: 50%;
            animation: spin-slow 4s linear infinite;
            margin: 0 auto 1rem;
        }
        .portal-ring-inner {
            width: 40px; height: 40px;
            border: 1px solid #ff6b9d44;
            border-bottom-color: #ff6b9d;
            border-radius: 50%;
            animation: spin-slow 2.5s linear infinite reverse;
            margin: 9px auto;
        }
        .title-main {
            font-size: clamp(1.8rem, 5vw, 3.2rem);
            font-weight: 500;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: #e8d5ff;
            animation: title-glitch 6s ease-in-out infinite;
            position: relative;
            display: inline-block;
        }
        .title-main::before {
            content: attr(data-text);
            position: absolute; inset: 0;
            color: #ff6b9d;
            clip-path: polygon(0 30%, 100% 30%, 100% 50%, 0 50%);
            transform: translateX(3px);
            opacity: 0.6;
        }
        .title-sub {
            font-size: 0.75rem;
            letter-spacing: 0.4em;
            color: #8866aa;
            margin-top: 0.5rem;
            text-transform: uppercase;
        }
        .divider-line {
            width: 80px; height: 1px;
            background: linear-gradient(90deg, transparent, #8844cc, transparent);
            margin: 1.5rem auto;
            animation: pulse-glow 3s ease-in-out infinite;
        }

        .btn-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
            gap: 1rem;
            max-width: 700px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        .ex-btn {
            position: relative;
            padding: 1rem 0.5rem;
            border: none;
            cursor: pointer;
            color: #e8d5ff;
            font-family: sans-serif;
            font-size: 0.85rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            background: transparent;
            animation: float ease-in-out infinite;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.3s;
        }
        .ex-btn:hover .btn-shape { opacity: 1; transform: scale(1.12); }
        .ex-btn:hover { color: #ffffff; }

        .btn-shape {
            position: absolute;
            inset: 0;
            opacity: 0.65;
            animation: warp 8s ease-in-out infinite;
            transition: opacity 0.3s, transform 0.3s;
        }
        .btn-label {
            position: relative;
            z-index: 1;
            line-height: 1.3;
            text-align: center;
        }
        .btn-num {
            display: block;
            font-size: 1.6rem;
            font-weight: 500;
            line-height: 1;
            margin-bottom: 2px;
        }
        .btn-word {
            display: block;
            font-size: 0.62rem;
            letter-spacing: 0.2em;
            opacity: 0.7;
        }
    </style>
</head>
<body>

    <div class="scanline-effect"></div>
    <div class="bg-stars" id="stars"></div>

    <div class="floating-orb" style="width:200px;height:200px;background:radial-gradient(circle,#6600cc44 0%,transparent 70%);top:-50px;left:-60px;animation-duration:14s;"></div>
    <div class="floating-orb" style="width:150px;height:150px;background:radial-gradient(circle,#cc006644 0%,transparent 70%);top:60%;right:-40px;animation-duration:10s;"></div>
    <div class="floating-orb" style="width:100px;height:100px;background:radial-gradient(circle,#0044cc33 0%,transparent 70%);top:30%;left:10%;animation-duration:18s;"></div>

    <svg class="corner-deco" style="top:10px;left:10px" viewBox="0 0 60 60"><path d="M5 30 L5 5 L30 5" fill="none" stroke="#bb88ff" stroke-width="0.5"/><circle cx="5" cy="5" r="2" fill="#bb88ff"/></svg>
    <svg class="corner-deco" style="top:10px;right:10px" viewBox="0 0 60 60"><path d="M55 30 L55 5 L30 5" fill="none" stroke="#ff6b9d" stroke-width="0.5"/><circle cx="55" cy="5" r="2" fill="#ff6b9d"/></svg>
    <svg class="corner-deco" style="bottom:10px;left:10px" viewBox="0 0 60 60"><path d="M5 30 L5 55 L30 55" fill="none" stroke="#66aaff" stroke-width="0.5"/><circle cx="5" cy="55" r="2" fill="#66aaff"/></svg>
    <svg class="corner-deco" style="bottom:10px;right:10px" viewBox="0 0 60 60"><path d="M55 30 L55 55 L30 55" fill="none" stroke="#88ffcc" stroke-width="0.5"/><circle cx="55" cy="55" r="2" fill="#88ffcc"/></svg>

    <div class="title-wrap">
        <div class="portal-ring"><div class="portal-ring-inner"></div></div>
        <div class="title-main" data-text="Exercícios">Exercícios</div>
        <div class="divider-line"></div>
        <div class="title-sub">selecione o seu destino</div>
    </div>

    <div class="btn-grid">
        <?php
        $palettes = [
            ['bg' => '#3b0099', 'border' => '#9966ff'],
            ['bg' => '#990033', 'border' => '#ff6699'],
            ['bg' => '#004488', 'border' => '#66aaff'],
            ['bg' => '#005533', 'border' => '#44cc88'],
            ['bg' => '#883300', 'border' => '#ffaa44'],
            ['bg' => '#660066', 'border' => '#ff44ff'],
            ['bg' => '#004466', 'border' => '#44ddff'],
            ['bg' => '#552200', 'border' => '#ff8855'],
            ['bg' => '#003355', 'border' => '#55aacc'],
            ['bg' => '#440055', 'border' => '#cc55ff'],
            ['bg' => '#005544', 'border' => '#55ffcc'],
            ['bg' => '#553300', 'border' => '#ffcc33'],
            ['bg' => '#220044', 'border' => '#8844aa'],
        ];

        $warpDelays    = [0, 1.2, 2.4, 0.6, 1.8, 3.0, 0.3, 1.5, 2.7, 0.9, 2.1, 3.3, 0.1];
        $floatDurations = [3.2, 3.8, 4.1, 3.5, 4.4, 3.1, 4.7, 3.9, 3.3, 4.2, 3.6, 4.0, 3.7];
        $rotations     = ['-2deg','1deg','-3deg','2deg','-1deg','3deg','-2deg','1.5deg','-1.5deg','2.5deg','-2.5deg','1deg','-1deg'];

        for ($i = 1; $i <= 13; $i++) {
            $idx    = $i - 1;
            $p      = $palettes[$idx];
            $rot    = $rotations[$idx];
            $fdur   = $floatDurations[$idx];
            $fdel   = number_format($i * 0.18, 2);
            $wdel   = $warpDelays[$idx];
            $wdur   = 7 + ($i % 4);
            $num    = str_pad($i, 2, '0', STR_PAD_LEFT);

            echo "
            <a href='exercicio{$i}.php' class='ex-btn' style='--rot:{$rot}; animation-duration:{$fdur}s; animation-delay:{$fdel}s;'>
                <div class='btn-shape' style='background:{$p['bg']}; border:1px solid {$p['border']}; animation-delay:{$wdel}s; animation-duration:{$wdur}s;'></div>
                <div class='btn-label'>
                    <span class='btn-num'>{$num}</span>
                    <span class='btn-word'>exercício</span>
                </div>
            </a>";
        }
        ?>
    </div>

    <script>
        const stars = document.getElementById('stars');
        for (let i = 0; i < 80; i++) {
            const s = document.createElement('div');
            s.className = 'star';
            s.style.left = Math.random() * 100 + '%';
            s.style.top  = Math.random() * 100 + '%';
            s.style.animationDelay    = (Math.random() * 4) + 's';
            s.style.animationDuration = (2 + Math.random() * 4) + 's';
            s.style.opacity = 0.2 + Math.random() * 0.8;
            stars.appendChild(s);
        }
    </script>

</body>
</html>