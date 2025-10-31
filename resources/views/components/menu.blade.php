<style>
    header {
        background: #ffffff;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        position: sticky;
        top: 0;
        z-index: 1000;
        backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(0,0,0,0.05);
    }
    nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.2rem 0;
    }
    .logo {
        font-size: 1.6rem;
        font-weight: 700;
        background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        transition: transform 0.3s;
    }
    .logo:hover {
        transform: scale(1.05);
    }
    .logo-icon {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
    }
    .logo-icon svg {
        width: 24px;
        height: 24px;
    }
    .menu-toggle {
        display: none;
        flex-direction: column;
        cursor: pointer;
        gap: 6px;
        padding: 8px;
        border-radius: 8px;
        transition: background 0.3s;
    }
    .menu-toggle:hover {
        background: #f1f5f9;
    }
    .menu-toggle span {
        width: 28px;
        height: 3px;
        background: #1e293b;
        border-radius: 3px;
        transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    }
    .menu-toggle.active span:nth-child(1) {
        transform: rotate(45deg) translate(9px, 9px);
        background: #2563eb;
    }
    .menu-toggle.active span:nth-child(2) {
        opacity: 0;
        transform: translateX(-10px);
    }
    .menu-toggle.active span:nth-child(3) {
        transform: rotate(-45deg) translate(8px, -8px);
        background: #2563eb;
    }
    .nav-links {
        display: flex;
        gap: 0.5rem;
        list-style: none;
        align-items: center;
        margin: 0;
        padding: 0;
    }
    .nav-links li {
        position: relative;
    }
    .nav-link {
        text-decoration: none;
        color: #475569;
        font-weight: 500;
        font-size: 0.95rem;
        transition: all 0.3s;
        padding: 0.65rem 1.25rem;
        display: block;
        position: relative;
        border-radius: 8px;
    }
    .nav-link:hover {
        color: #2563eb;
        background: #eff6ff;
    }
    .nav-link.active {
        color: #2563eb;
        background: #eff6ff;
        font-weight: 600;
    }
    .nav-link::before {
        content: '';
        position: absolute;
        bottom: 8px;
        left: 50%;
        transform: translateX(-50%);
        width: 0;
        height: 3px;
        background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
        border-radius: 2px;
        transition: width 0.3s;
    }
    .nav-link.active::before {
        width: 60%;
    }
    .btn {
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s;
        display: inline-block;
    }
    .btn-primary {
        background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
        color: #fff;
        border: none;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        position: relative;
        overflow: hidden;
    }
    .btn-primary::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        transition: left 0.5s;
    }
    .btn-primary:hover::before {
        left: 100%;
    }
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
    }
    @media (max-width: 768px) {
        nav {
            padding: 1rem 0;
        }
        .logo {
            font-size: 1.4rem;
        }
        .logo-icon {
            width: 36px;
            height: 36px;
        }
        .menu-toggle {
            display: flex;
        }
        .nav-links {
            position: fixed;
            top: 73px;
            left: 0;
            right: 0;
            background: #ffffff;
            flex-direction: column;
            padding: 2rem 1.5rem;
            gap: 0.5rem;
            box-shadow: 0 8px 30px rgba(0,0,0,0.15);
            transform: translateX(-100%);
            transition: transform 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            z-index: 999;
            border-top: 1px solid rgba(0,0,0,0.05);
        }
        .nav-links.active {
            transform: translateX(0);
        }
        .nav-link {
            font-size: 1.05rem;
            padding: 1rem 1.25rem;
            border-bottom: 1px solid #f1f5f9;
            border-radius: 10px;
            text-align: left;
        }
        .nav-link:last-child {
            border-bottom: none;
        }
        .nav-link::before {
            display: none;
        }
        .nav-links .btn {
            width: 100%;
            text-align: center;
            margin-top: 0.5rem;
            padding: 1rem;
            font-size: 1.05rem;
        }
    }
</style>

<header>
    <nav class="container">
        <a href="#home" class="logo">
            <div class="logo-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2L2 7L12 12L22 7L12 2Z" fill="#ffffff"/>
                    <path d="M2 17L12 22L22 17" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M2 12L12 17L22 12" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <span>Suboxone Doctor FL</span>
        </a>
        <div class="menu-toggle" id="menuToggle" aria-label="Toggle menu">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <ul class="nav-links" id="navLinks">
            <li><a href="#home" class="nav-link active">Home</a></li>
            <li><a href="#services" class="nav-link">Services</a></li>
            <li><a href="#pricing" class="nav-link">Pricing</a></li>
            <li><a href="#contact" class="nav-link">Contact</a></li>
            <li><a href="tel:239-748-1020" class="btn btn-primary">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="display: inline-block; vertical-align: middle; margin-right: 6px;">
                    <path d="M22 16.92V19.92C22 20.98 21.1 21.84 20.04 21.92C19.5 21.97 19 22 18.5 22C9.94 22 2.94 15 2.94 6.5C2.94 6 2.97 5.5 3.02 4.96C3.1 3.9 3.96 3 5 3H8C9.1 3 10 3.9 10 5V8.09C10 9.14 9.32 10.06 8.32 10.29L6.07 10.79C7.22 15.06 10.94 18.78 15.21 19.93L15.71 17.68C15.94 16.68 16.86 16 17.91 16H20.92C22.02 16 22.92 16.9 22.92 18Z" fill="white"/>
                </svg>
                Call Now
            </a></li>
        </ul>
    </nav>
</header>
