<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $settings->site_name ?? 'Notice Management' }}</title>
    <meta name="description" content="{{ $settings-> meta_description ?? ''}}">
    <meta name="keywords" content="{{ $settings->meta_keywords ?? ''}}">

    <!-- Favicons -->
    <link rel="icon" href="{{ asset('assets/img/favicon.png') }}" type="image/x-icon">

    <!-- CSS Files -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('CSS/style.css') }}">
    <link rel="stylesheet" href="{{ asset('CSS/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('CSS/app.css') }}">
    <link rel="stylesheet" href="{{ asset('CSS/bca.css') }}">
    <link rel="stylesheet" href="{{ asset('CSS/notice.css') }}">
    <link rel="stylesheet" href="{{ asset('CSS/pages.css') }}">
</head>

<header class="header-modern">
    <div class="header-wrapper">
        <div class="container">
            <div class="header-content">
                <!-- Brand Section -->
                <div class="brand-section">
                    <a href="{{ route('home') }}" class="logo-link">
                        <div class="logo-circle">
                            <i class="fa-solid fa-graduation-cap"></i>
                        </div>
                        <div class="brand-text">
                            <span class="brand-name">{{ $settings->site_name ?? 'Notice Management' }}</span>
                            <span class="brand-tagline">Your Academic Hub</span>
                        </div>
                    </a>
                </div>
            </div>

            <!-- News Ticker Bar -->
            <div class="news-ticker-bar">
                <div class="ticker-wrapper">
                    <div class="ticker-icon">
                        <i class="fa-solid fa-bullhorn"></i>
                        <span class="ticker-label">Latest News</span>
                    </div>
                    <div class="ticker-content">
                        @if($featuredNotices && $featuredNotices->count() > 0)
                        <marquee behavior="scroll" direction="left" scrollamount="5" onmouseover="this.stop();" onmouseout="this.start();">
                            @foreach($featuredNotices as $notice)
                                <a href="{{ route('notices.show', $notice) }}" class="ticker-link">
                                    <span class="badge-{{ strtolower($notice->type) }}">{{ ucfirst($notice->type) }}</span>
                                    <span class="ticker-text">{{ $notice->title }}</span>
                                </a>
                                @if(!$loop->last)
                                    <span class="divider">•</span>
                                @endif
                            @endforeach
                        </marquee>
                        @elseif($latestNotice)
                        <a href="{{ route('notices.show', $latestNotice) }}" class="ticker-link">
                            <span class="badge-news">News</span>
                            <span class="ticker-text">{{ $latestNotice->title }}</span>
                        </a>
                        @else
                        <a href="{{ route('notices.index') }}" class="ticker-link">
                            <span class="badge-news">Updates</span>
                            <span class="ticker-text">Check our latest academic announcements</span>
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<style>
.header-modern {
    background: #ffffff;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    position: sticky;
    top: 0;
    z-index: 1000;
    border-bottom: 4px solid transparent;
    border-image: linear-gradient(90deg, #FF6B6B, #4ECDC4, #45B7D1, #96CEB4, #FFEAA7) 1;
}

.header-wrapper {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 20px 0 0;
}

.header-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 15px;
}

.brand-section {
    flex: 1;
}

.logo-link {
    display: flex;
    align-items: center;
    gap: 15px;
    text-decoration: none;
    transition: transform 0.3s ease;
}

.logo-link:hover {
    transform: translateX(5px);
}

.logo-circle {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #FF6B6B, #FF8E53);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 8px 20px rgba(255, 107, 107, 0.4);
    animation: pulse 2s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

.logo-circle i {
    font-size: 28px;
    color: white;
}

.brand-text {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.brand-name {
    font-size: 24px;
    font-weight: 700;
    color: white;
    letter-spacing: 0.5px;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
}

.brand-tagline {
    font-size: 12px;
    color: rgba(255, 255, 255, 0.9);
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.quick-actions {
    display: flex;
    gap: 12px;
}

.action-btn {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(10px);
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-radius: 50px;
    color: white;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.action-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.2);
    transition: left 0.4s ease;
}

.action-btn:hover::before {
    left: 100%;
}

.action-btn:hover {
    background: rgba(255, 255, 255, 0.25);
    transform: translateY(-3px);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    color: white;
}

.action-btn i {
    font-size: 16px;
}

.news-ticker-bar {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 0;
    margin: 0;
    border-radius: 0 0 15px 15px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.ticker-wrapper {
    display: flex;
    align-items: stretch;
    overflow: hidden;
}

.ticker-icon {
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(10px);
    padding: 15px 25px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    position: relative;
    border-right: 2px solid rgba(255, 255, 255, 0.2);
}

.ticker-icon i {
    font-size: 20px;
    color: white;
    animation: shake 3s ease-in-out infinite;
}

.ticker-label {
    color: black;
    font-weight: 700;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 1px;
    white-space: nowrap;
}

@keyframes shake {
    0%, 100% { transform: rotate(0deg); }
    5%, 15%, 25% { transform: rotate(-15deg); }
    10%, 20% { transform: rotate(15deg); }
}

.ticker-content {
    flex: 1;
    padding: 0 20px;
    overflow: hidden;
    background: rgba(255, 255, 255, 0.95);
}

.ticker-content marquee {
    padding: 15px 0;
}

.ticker-link {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
    margin: 0 20px;
    transition: all 0.3s ease;
}

.ticker-link:hover .ticker-text {
    color: #667eea;
    text-decoration: underline;
}

.ticker-link [class^="badge-"] {
    display: inline-block;
    padding: 5px 14px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: black;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
}

.badge-news {
    background: linear-gradient(135deg, #667eea, #764ba2);
}

.badge-admission {
    background: linear-gradient(135deg, #4ECDC4, #44A08D);
}

.badge-result {
    background: linear-gradient(135deg, #FF6B6B, #FF8E53);
}

.badge-entrance {
    background: linear-gradient(135deg, #FFEAA7, #FDCB6E);
    color: #2d3436;
}

.badge-notice {
    background: linear-gradient(135deg, #A29BFE, #6C5CE7);
}

.ticker-text {
    color: #2d3436;
    font-size: 14px;
    font-weight: 500;
    transition: color 0.3s ease;
}

.divider {
    color: #667eea;
    font-size: 20px;
    margin: 0 15px;
    font-weight: bold;
}

@media (max-width: 992px) {
    .brand-name {
        font-size: 20px;
    }

    .logo-circle {
        width: 50px;
        height: 50px;
    }

    .logo-circle i {
        font-size: 24px;
    }
}

@media (max-width: 768px) {
    .header-wrapper {
        padding: 15px 0 0;
    }

    .header-content {
        flex-direction: column;
        gap: 15px;
        align-items: flex-start;
    }

    .quick-actions {
        width: 100%;
        justify-content: space-between;
    }

    .action-btn {
        flex: 1;
        justify-content: center;
        padding: 10px 16px;
        font-size: 13px;
    }

    .brand-name {
        font-size: 18px;
    }

    .brand-tagline {
        font-size: 11px;
    }

    .ticker-icon {
        padding: 12px 20px;
    }

    .ticker-label {
        font-size: 12px;
    }

    .ticker-text {
        font-size: 13px;
    }
}

@media (max-width: 480px) {
    .action-btn span {
        display: none;
    }

    .action-btn {
        width: 45px;
        height: 45px;
        padding: 0;
        justify-content: center;
        flex: initial;
    }

    .quick-actions {
        gap: 8px;
    }
}
</style>
