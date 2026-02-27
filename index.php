<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CWTPI | Excellence in MICE & Conference Engineering</title>
    <meta name="description"
        content="Technology-Driven MICE Partner for Impactful Conferences. Built on 30+ years of leadership excellence.">

    <!-- Sophisticated Typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    maxWidth: {
                        'custom': '1600px',
                    },
                    fontFamily: {
                        sans: ['"Instrument Sans"', 'sans-serif'],
                        display: ['"Space Grotesk"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#fdf8f6',
                            100: '#f2e9e4',
                            500: '#e63946',
                            600: '#d62828',
                            dark: '#1a1a1a',
                            slate: '#4a4e69',
                        }
                    },
                    animation: {
                        'reveal-up': 'revealUp 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) forwards',
                    },
                    keyframes: {
                        revealUp: {
                            '0%': {
                                opacity: '1',
                                transform: 'translateY(0)'
                            },
                            '100%': {
                                opacity: '1',
                                transform: 'translateY(0)'
                            },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background-color: #ffffff;
            color: #1a1a1a;
            overflow-x: hidden;
            width: 100%;
        }

        .section-container {
            width: 85%;
            max-width: 1600px;
            margin-left: auto;
            margin-right: auto;
        }

        @media (max-width: 768px) {
            .section-container {
                width: 90%;
            }
        }

        .reveal-item {
            opacity: 1 !important;
            transform: none !important;
        }

        /* Structured Decorative Grid */
        .bg-grid {
            background-image: radial-gradient(#e5e7eb 1px, transparent 1px);
            background-size: 40px 40px;
        }

        .stat-border {
            border-left: 1px solid #e5e7eb;
            padding-left: 1.5rem;
        }

        @media (max-width: 640px) {
            .stat-border {
                border-left: 2px solid #e63946;
                padding-left: 1rem;
            }
        }
    </style>
</head>

<body class="font-sans antialiased text-brand-dark">

    <?php include 'components/header.php'; ?>

    <?php include 'components/hero.php'; ?>

    <?php include 'components/about.php'; ?>

    <?php include 'components/works.php'; ?>

    <?php include 'components/awards.php'; ?>

    <?php include 'components/technology.php'; ?>

    <?php include 'components/promise.php'; ?>

    <?php include 'components/footer.php'; ?>

</body>

</html>