/**
 * INFYNOSPARK TECHNOLOGIES - Main Application Utilities
 */

document.addEventListener('DOMContentLoaded', () => {
    // ==========================================================================
    // Theme Toggle Functionality (Dark / Light Mode)
    // ==========================================================================
    const themeToggleBtn = document.getElementById('theme-toggle-btn');
    const drawerThemeToggleBtn = document.getElementById('drawer-theme-toggle-btn');

    const toggleTheme = () => {
        const currentTheme = document.documentElement.getAttribute('data-theme') || 'dark';
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        
        document.documentElement.setAttribute('data-theme', newTheme);
        localStorage.setItem('infynospark_theme', newTheme);
    };

    if (themeToggleBtn) {
        themeToggleBtn.addEventListener('click', toggleTheme);
    }
    if (drawerThemeToggleBtn) {
        drawerThemeToggleBtn.addEventListener('click', toggleTheme);
    }

    // Smooth Scrolling for internal anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                e.preventDefault();
                const headerOffset = 80;
                const elementPosition = targetElement.getBoundingClientRect().top;
                const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });

    // Page-wide background subtle gold atmospheric glow position tracker (spans main content area)
    const mainContent = document.querySelector('.main-content');
    if (mainContent) {
        mainContent.addEventListener('mousemove', (e) => {
            const rect = mainContent.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            mainContent.style.setProperty('--mouse-x', `${x}px`);
            mainContent.style.setProperty('--mouse-y', `${y}px`);
        });
    }


    // Loading Intro Screen Handler (First Session Only)
    const loadingScreen = document.getElementById('loading-screen');
    const loadingVideo = document.getElementById('loading-video');

    if (loadingScreen) {
        if (sessionStorage.getItem('infynospark_intro_seen') === 'true') {
            loadingScreen.style.display = 'none';
        } else {
            const dismissLoading = () => {
                if (loadingScreen.classList.contains('fade-out')) return;
                sessionStorage.setItem('infynospark_intro_seen', 'true');
                loadingScreen.classList.add('fade-out');
                setTimeout(() => {
                    loadingScreen.style.display = 'none';
                }, 600);
            };

            if (loadingVideo) {
                loadingVideo.currentTime = 0;
                loadingVideo.play().catch(() => {
                    setTimeout(dismissLoading, 800);
                });
                loadingVideo.addEventListener('ended', dismissLoading);
                loadingVideo.addEventListener('error', dismissLoading);
                setTimeout(dismissLoading, 3000);
            } else {
                setTimeout(dismissLoading, 1500);
            }
        }
    }





    // Statistics Counter Animation
    const statCards = document.querySelectorAll('.stat-number');
    if ('IntersectionObserver' in window && statCards.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('counted');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        statCards.forEach(stat => observer.observe(stat));
    }

    // ==========================================================================
    // Interactive Chart.js Initialization for Market Trends Section
    // ==========================================================================
    const lineCanvas = document.getElementById('lineChartCanvas');
    const doughnutCanvas = document.getElementById('doughnutChartCanvas');

    if (lineCanvas && doughnutCanvas && typeof Chart !== 'undefined') {
        let lineChartInstance = null;
        let doughnutChartInstance = null;

        const initCharts = () => {
            if (lineChartInstance || doughnutChartInstance) return;

            // Global Chart Defaults for Dark Gold Theme
            Chart.defaults.font.family = "'Inter', 'Outfit', sans-serif";
            Chart.defaults.color = '#A8A8A8';

            // 1. Line Chart: Development Trends Over Time
            const lineCtx = lineCanvas.getContext('2d');
            lineChartInstance = new Chart(lineCtx, {
                type: 'line',
                data: {
                    labels: ['2021', '2022', '2023', '2024', '2025', '2026'],
                    datasets: [
                        {
                            label: 'Web Development',
                            data: [72, 65, 56, 48, 38, 32],
                            borderColor: '#60A5FA',
                            backgroundColor: 'rgba(96, 165, 250, 0.1)',
                            borderWidth: 3,
                            pointBackgroundColor: '#60A5FA',
                            pointRadius: 4,
                            pointHoverRadius: 7,
                            tension: 0.4
                        },
                        {
                            label: 'Mobile Applications',
                            data: [42, 48, 55, 60, 63, 64],
                            borderColor: '#F43F5E',
                            backgroundColor: 'rgba(244, 63, 94, 0.1)',
                            borderWidth: 3,
                            pointBackgroundColor: '#F43F5E',
                            pointRadius: 4,
                            pointHoverRadius: 7,
                            tension: 0.4
                        },
                        {
                            label: 'Desktop Applications',
                            data: [22, 18, 14, 9, 6, 4],
                            borderColor: '#10B981',
                            backgroundColor: 'rgba(16, 185, 129, 0.1)',
                            borderWidth: 3,
                            pointBackgroundColor: '#10B981',
                            pointRadius: 4,
                            pointHoverRadius: 7,
                            tension: 0.4
                        },
                        {
                            label: 'Data Science & AI',
                            data: [8, 12, 20, 32, 46, 65],
                            borderColor: '#D4AF37',
                            backgroundColor: 'rgba(212, 175, 55, 0.15)',
                            borderWidth: 3,
                            pointBackgroundColor: '#D4AF37',
                            pointRadius: 4,
                            pointHoverRadius: 7,
                            tension: 0.4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: {
                        duration: 1400,
                        easing: 'easeOutQuart'
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: '#0c0c14',
                            borderColor: '#D4AF37',
                            borderWidth: 1,
                            titleColor: '#FFFFFF',
                            bodyColor: '#E2E2E2',
                            titleFont: { size: 13, weight: 'bold' },
                            bodyFont: { size: 12 },
                            padding: 10,
                            displayColors: true,
                            callbacks: {
                                label: function(context) {
                                    return ` ${context.dataset.label}: ${context.parsed.y}%`;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                color: 'rgba(212, 175, 55, 0.08)',
                                drawBorder: false
                            },
                            ticks: {
                                color: '#A8A8A8',
                                font: { size: 11 }
                            }
                        },
                        y: {
                            min: 0,
                            max: 80,
                            grid: {
                                color: 'rgba(212, 175, 55, 0.08)',
                                drawBorder: false
                            },
                            ticks: {
                                color: '#A8A8A8',
                                font: { size: 11 },
                                callback: function(value) {
                                    return value + '%';
                                }
                            }
                        }
                    }
                }
            });

            // 2. Doughnut Chart: Current Market Distribution (2026)
            const doughnutCtx = doughnutCanvas.getContext('2d');
            doughnutChartInstance = new Chart(doughnutCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Web Development', 'Mobile Applications', 'Desktop Applications', 'Data Science & AI'],
                    datasets: [{
                        data: [32, 64, 4, 28],
                        backgroundColor: [
                            '#60A5FA',
                            '#F43F5E',
                            '#10B981',
                            '#F59E0B'
                        ],
                        borderColor: '#08080C',
                        borderWidth: 3,
                        hoverOffset: 10
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',
                    animation: {
                        animateRotate: true,
                        animateScale: true,
                        duration: 1400,
                        easing: 'easeOutQuart'
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: '#0c0c14',
                            borderColor: '#D4AF37',
                            borderWidth: 1,
                            titleColor: '#FFFFFF',
                            bodyColor: '#E2E2E2',
                            titleFont: { size: 13, weight: 'bold' },
                            bodyFont: { size: 12 },
                            padding: 10,
                            displayColors: true,
                            callbacks: {
                                label: function(context) {
                                    return ` ${context.label}: ${context.parsed}% Share`;
                                }
                            }
                        }
                    }
                }
            });
        };

        // Scroll Intersection Observer to trigger entrance animation
        const trendsSection = document.getElementById('market-trends');
        if ('IntersectionObserver' in window && trendsSection) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        initCharts();
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.2 });

            observer.observe(trendsSection);
        } else {
            initCharts();
        }
    }

    // ==========================================================================
    // Interactive Golden Particle Horizon Animation over Background Image
    // ==========================================================================
    const heroCanvas = document.getElementById('hero-waves-canvas');
    if (heroCanvas) {
        const ctx = heroCanvas.getContext('2d');
        let width, height;
        let mouse = { x: 0, y: 0, targetX: 0, targetY: 0 };
        let particles = [];

        const resize = () => {
            const heroElem = heroCanvas.parentElement;
            if (heroElem) {
                width = heroCanvas.width = heroElem.offsetWidth;
                height = heroCanvas.height = heroElem.offsetHeight;
                mouse.x = mouse.targetX = width / 2;
                mouse.y = mouse.targetY = height / 2;
                initParticles();
            }
        };

        const initParticles = () => {
            particles = [];
            const count = 45;
            for (let i = 0; i < count; i++) {
                particles.push({
                    x: Math.random() * width,
                    y: height * (0.65 + Math.random() * 0.3),
                    radius: Math.random() * 2.2 + 0.8,
                    color: Math.random() > 0.4 ? '#F5E6A8' : '#D4AF37',
                    vx: (Math.random() - 0.5) * 0.4,
                    vy: -Math.random() * 0.6 - 0.2,
                    opacity: Math.random() * 0.8 + 0.2,
                    pulseSpeed: Math.random() * 0.03 + 0.01
                });
            }
        };

        window.addEventListener('resize', resize);
        resize();

        const heroParent = heroCanvas.parentElement;
        if (heroParent) {
            heroParent.addEventListener('mousemove', (e) => {
                const rect = heroParent.getBoundingClientRect();
                mouse.targetX = e.clientX - rect.left;
                mouse.targetY = e.clientY - rect.top;
            });
        }

        const renderHorizonParticles = () => {
            mouse.x += (mouse.targetX - mouse.x) * 0.05;
            mouse.y += (mouse.targetY - mouse.y) * 0.05;

            ctx.clearRect(0, 0, width, height);

            // Dynamic mouse spotlight glow over golden horizon
            const spotlight = ctx.createRadialGradient(
                mouse.x, mouse.y, 10,
                mouse.x, mouse.y, 450
            );
            spotlight.addColorStop(0, 'rgba(212, 175, 55, 0.14)');
            spotlight.addColorStop(0.5, 'rgba(212, 175, 55, 0.03)');
            spotlight.addColorStop(1, 'rgba(0, 0, 0, 0)');
            ctx.fillStyle = spotlight;
            ctx.fillRect(0, 0, width, height);

            // Render and update streaming golden particles
            particles.forEach((p) => {
                p.x += p.vx + (mouse.x - width / 2) * 0.0002;
                p.y += p.vy + (mouse.y - height / 2) * 0.0001;
                p.opacity += Math.sin(Date.now() * 0.003 * p.pulseSpeed) * 0.015;

                if (p.opacity < 0.1) p.opacity = 0.1;
                if (p.opacity > 0.9) p.opacity = 0.9;

                if (p.y < height * 0.45 || p.x < 0 || p.x > width) {
                    p.x = Math.random() * width;
                    p.y = height * (0.8 + Math.random() * 0.18);
                    p.opacity = 0.1;
                }

                ctx.save();
                ctx.beginPath();
                ctx.arc(p.x, p.y, p.radius, 0, Math.PI * 2);
                ctx.fillStyle = p.color;
                ctx.globalAlpha = p.opacity;
                ctx.shadowColor = '#D4AF37';
                ctx.shadowBlur = 8;
                ctx.fill();
                ctx.restore();
            });

            requestAnimationFrame(renderHorizonParticles);
        };

        renderHorizonParticles();
    }

    // Console brand output
    console.log('%c INFYNOSPARK TECHNOLOGIES ', 'background: #030303; color: #D4AF37; font-size: 14px; font-weight: bold; border: 1px solid #D4AF37; padding: 4px 8px; border-radius: 4px;');
});


