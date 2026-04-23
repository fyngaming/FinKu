<svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes }}>
    <defs>
        <linearGradient id="logoGradPrimary" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" style="stop-color:#6366f1"/>
            <stop offset="100%" style="stop-color:#4f46e5"/>
        </linearGradient>
        <linearGradient id="logoGradSecondary" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" style="stop-color:#10b981"/>
            <stop offset="100%" style="stop-color:#059669"/>
        </linearGradient>
        <filter id="glow" x="-20%" y="-20%" width="140%" height="140%">
            <feGaussianBlur stdDeviation="2" result="blur" />
            <feComposite in="SourceGraphic" in2="blur" operator="over" />
        </filter>
    </defs>
    
    <!-- Outer Ring -->
    <circle cx="32" cy="32" r="30" stroke="url(#logoGradPrimary)" stroke-width="0.5" opacity="0.2" />
    
    <!-- Main Shape: Wallet/Safe Hybrid -->
    <rect x="14" y="20" width="36" height="28" rx="6" fill="url(#logoGradPrimary)" fill-opacity="0.1" stroke="url(#logoGradPrimary)" stroke-width="2" />
    <path d="M14 26C14 22.6863 16.6863 20 20 20H44C47.3137 20 50 22.6863 50 26V28H14V26Z" fill="url(#logoGradPrimary)" fill-opacity="0.2" />
    
    <!-- Accent: Data/Growth Lines -->
    <rect x="20" y="36" width="4" height="6" rx="1" fill="url(#logoGradSecondary)" />
    <rect x="26" y="32" width="4" height="10" rx="1" fill="url(#logoGradSecondary)" opacity="0.8" />
    <rect x="32" y="28" width="4" height="14" rx="1" fill="url(#logoGradSecondary)" opacity="0.6" />
    
    <!-- Currency Symbol/Point -->
    <circle cx="42" cy="34" r="4" fill="white" fill-opacity="0.1" stroke="url(#logoGradSecondary)" stroke-width="1.5" />
    <path d="M42 32V36M40 34H44" stroke="url(#logoGradSecondary)" stroke-width="1" stroke-linecap="round" />
</svg>
