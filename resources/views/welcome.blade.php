<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Portafolio Brayam Hurtado</title>
    <meta name="description" content="Portafolio profesional de Brayam Hurtado, desarrollador web full-stack especializado en crear aplicaciones modernas y responsivas utilizando tecnologías como HTML, CSS, JavaScript, React y más." />
    <meta name="keywords" content="Brayam Hurtado, desarrollador web, full-stack, portfolio, proyectos web, HTML, CSS, JavaScript, React, Node.js" />
    <meta name="author" content="Brayam Hurtado" />
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/stylo.css') }}">
</head>
<body>
    <header id="header" role="banner" aria-label="Barra de navegación principal" class="header-flex">
        <div class="header-logo flex items-center gap-2">
            <img class="verticalAmarillo"src="{{ asset('storage/imagenes/Logo_mi_portafolio.png') }}" />  
            <span class="page-name font-bold text-xl text-white">BryamCode()</span>
        </div>
        <nav role="navigation" aria-label="Menú principal" class="nav-right">
            <ul>
                <li><a href="#home" class="nav-link">Inicio</a></li>
                <li><a href="#about" class="nav-link">Sobre mí</a></li>
                <li><a href="#skills" class="nav-link">Habilidades</a></li>
                <li><a href="#projects" class="nav-link">Proyectos</a></li>
                <li><a href="#contact" class="nav-link">Contacto</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <!-- Hero Section -->
        <section id="home" tabindex="-1" aria-label="Introducción y saludo" class="section">
            <h1>¡Hola Mundo! 👋</h1>
            <p>Soy <strong style="color: var(--primary-light);">Brayam Hurtado</strong>, desarrollador web full-stack. Bienvenido/a a mi portafolio creativo.</p>
            <a href="#about" class="btn-primary" aria-label="Conóceme más">Conóceme más
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true" width="20" height="20">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </section>
        <!-- Sobre Mí -->
        <section id="about" aria-labelledby="about-title" class="section container" tabindex="-1">
            <h2 id="about-title" class="section-title">👨‍💻 Sobre Mí</h2>
            <div id="about-content">
                <div class="profile-image-wrapper" aria-hidden="true">
                    <img class="verticalAmarillo"src="{{ asset('storage/imagenes/imagenes.jpg') }}" />               
                </div>
                <div class="bio">
                    <h3>Brayam Hurtado</h3>
                    <p>Desarrollador web full-stack con experiencia en creación de aplicaciones web modernas y responsivas. Apasionado por la tecnología, el diseño limpio y la experiencia de usuario excepcional.</p>
                    <p>Me especializo en convertir ideas complejas en soluciones digitales intuitivas y eficientes. Siempre aprendiendo nuevas tecnologías y mejorando mis habilidades.</p>
                    <div class="highlights" role="list" aria-label="Resumen de experiencia y proyectos completados">
                        <span class="highlight" role="listitem">+1 año de experiencia</span>
                        <span class="highlight" role="listitem">6+ proyectos completados</span>
                    </div>
                </div>
            </div>
        </section>
        <!-- Habilidades -->
        <section id="skills" aria-labelledby="skills-title" class="section container" tabindex="-1">
            <h2 id="skills-title" class="section-title">💻 Mis Habilidades</h2>
            <div class="skills-grid" role="list" aria-label="Lista de habilidades técnicas">
                <article class="skill-card" role="listitem" aria-label="HTML5 al 90 por ciento">
                    <div class="skill-icon"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg" alt="Ícono de HTML5" width="64" height="64" loading="lazy"></div>
                    <h3 class="skill-name">HTML5</h3>
                    <div class="skill-bar" aria-hidden="true"><div class="skill-level" style="width: 90%;"></div></div>
                </article>
                <article class="skill-card" role="listitem" aria-label="CSS3 al 85 por ciento">
                    <div class="skill-icon"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg" alt="Ícono de CSS3" width="64" height="64" loading="lazy"></div>
                    <h3 class="skill-name">CSS3</h3>
                    <div class="skill-bar" aria-hidden="true"><div class="skill-level" style="width: 85%;"></div></div>
                </article>
                <article class="skill-card" role="listitem" aria-label="JavaScript al 80 por ciento">
                    <div class="skill-icon"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/javascript/javascript-original.svg" alt="Ícono de JavaScript" width="64" height="64" loading="lazy"></div>
                    <h3 class="skill-name">JavaScript</h3>
                    <div class="skill-bar" aria-hidden="true"><div class="skill-level" style="width: 80%;"></div></div>
                </article>
                <article class="skill-card" role="listitem" aria-label="GitHub al 85 por ciento">
                    <div class="skill-icon"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/github/github-original.svg" alt="Ícono de GitHub" width="64" height="64" loading="lazy"></div>
                    <h3 class="skill-name">GitHub</h3>
                    <div class="skill-bar" aria-hidden="true"><div class="skill-level" style="width: 85%;"></div></div>
                </article>
                <article class="skill-card" role="listitem" aria-label="PHP al 75 por ciento">
                    <div class="skill-icon"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg" alt="Ícono de PHP" width="64" height="64" loading="lazy"></div>
                    <h3 class="skill-name">PHP</h3>
                    <div class="skill-bar" aria-hidden="true"><div class="skill-level" style="width: 75%;"></div></div>
                </article>
                <article class="skill-card" role="listitem" aria-label="Node.js al 65 por ciento">
                    <div class="skill-icon"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/nodejs/nodejs-original.svg" alt="Ícono de Node.js" width="64" height="64" loading="lazy"></div>
                    <h3 class="skill-name">Node.js</h3>
                    <div class="skill-bar" aria-hidden="true"><div class="skill-level" style="width: 65%;"></div></div>
                </article>
                <article class="skill-card" role="listitem" aria-label="MySQL al 70 por ciento">
                    <div class="skill-icon"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mysql/mysql-original.svg" alt="Ícono de MySQL" width="64" height="64" loading="lazy"></div>
                    <h3 class="skill-name">MySQL</h3>
                    <div class="skill-bar" aria-hidden="true"><div class="skill-level" style="width: 70%;"></div></div>
                </article>
                <article class="skill-card" role="listitem" aria-label="Java al 70 por ciento">
                    <div class="skill-icon"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/java/java-original.svg" alt="Ícono de Java" width="64" height="64" loading="lazy"></div>
                    <h3 class="skill-name">Java</h3>
                    <div class="skill-bar" aria-hidden="true"><div class="skill-level" style="width: 70%;"></div></div>
                </article>
                <article class="skill-card" role="listitem" aria-label="PostgreSQL al 70 por ciento">
                    <div class="skill-icon"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/postgresql/postgresql-original.svg" alt="Ícono de PostgreSQL" width="64" height="64" loading="lazy"></div>
                    <h3 class="skill-name">PostgreSQL</h3>
                    <div class="skill-bar" aria-hidden="true"><div class="skill-level" style="width: 70%;"></div></div>
                </article>
                <article class="skill-card" role="listitem" aria-label="Laravel al 60 por ciento">
                    <div class="skill-icon">
                        <img src="https://logo.svgcdn.com/l/laravel.svg" alt="Laravel">
                    </div>
                    <h3 class="skill-name">Laravel</h3>
                    <div class="skill-bar" aria-hidden="true">
                        <div class="skill-level" style="width: 60%;"></div>
                    </div>
                </article>
            </div>
        </section>
        <!-- Proyectos -->
        <section id="projects" aria-labelledby="projects-title" class="section container" tabindex="-1">
            <h2 id="projects-title" class="section-title">✨ Proyectos Recientes</h2>
            <div class="projects-grid" role="list" aria-label="Lista de proyectos recientes">
                <article class="project-card" role="listitem" tabindex="0" aria-describedby="proj1-desc">
                    <div class="project-image" aria-hidden="true">
                        <video autoplay muted loop playsinline loading="lazy">
                            <source src="{{ asset('storage/videos/CrashZone.mp4') }}" type="video/mp4">
                            Tu navegador no soporta el video HTML5.
                        </video>
                    </div>
                    <div class="project-content">
                        <h3 class="project-title">Sitio De Georreferenciación</h3>
                        <p id="proj1-desc" class="project-description">Sistema de Georreferenciación en Accidentabilidad de tránsito de la ciudad de Cali</p>
                        <div class="project-tags" aria-label="Tecnologías usadas">
                            <span class="tech-tag">HTML</span>
                            <span class="tech-tag">CSS</span>
                            <span class="tech-tag">JavaScript</span>
                            <span class="tech-tag">PHP</span>
                            <span class="tech-tag">AJAX</span>
                            <span class="tech-tag">PostgreSQL</span><span class="tech-tag">HTML</span>
                            <span class="tech-tag">PostGIS</span>
                            <span class="tech-tag">HashMap</span>
                        </div>
                    </div> 
                </article>
                <article class="project-card" role="listitem" tabindex="0" aria-describedby="proj2-desc">
                    <div class="project-image" aria-hidden="true">
                        <video autoplay muted loop playsinline loading="lazy">
                            <source src="{{ asset('storage/videos/Clothing_Store.mp4') }}" type="video/mp4">
                            Tu navegador no soporta el video HTML5.
                        </video>
                    </div>
                    <div class="project-content">
                        <h3 class="project-title">Tienda de Ropa</h3>
                        <p id="proj2-desc" class="project-description">Tienda de ropa con catalogo, stock y carrito de compras</p>
                        <div class="project-tags" aria-label="Tecnologías usadas">
                            <span class="tech-tag">Java</span>
                            <span class="tech-tag">MySQL</span>
                        </div>
                    </div>
                </article>
                <article class="project-card" role="listitem" tabindex="0" aria-describedby="proj3-desc">
                    <div class="project-image" aria-hidden="true">
                        <img src="https://via.placeholder.com/600x400/0ea5e9/ffffff?text=App+Tareas" alt="" loading="lazy" />
                    </div>
                    <div class="project-content">
                        <h3 class="project-title">Gestor de Tareas</h3>
                        <p id="proj3-desc" class="project-description">Aplicación para gestión de tareas con autenticación de usuarios.</p>
                        <div class="project-tags" aria-label="Tecnologías usadas">
                            <span class="tech-tag">Vue.js</span>v    
                            <span class="tech-tag">Firebase</span>
                            <span class="tech-tag">Tailwind</span>
                        </div>
                    </div>
                </article>
                <article class="project-card" role="listitem" tabindex="0" aria-describedby="proj4-desc">
                    <div class="project-image" aria-hidden="true">
                        <img src="https://via.placeholder.com/600x400/10b981/ffffff?text=Blog" alt="" loading="lazy" />
                    </div>
                    <div class="project-content">
                        <h3 class="project-title">Blog Tecnológico</h3>
                        <p id="proj4-desc" class="project-description">Plataforma de blog con sistema de comentarios y categorías.</p>
                        <div class="project-tags" aria-label="Tecnologías usadas">
                            <span class="tech-tag">Laravel</span>
                            <span class="tech-tag">MySQL</span>
                            <span class="tech-tag">Alpine.js</span>
                        </div>
                    </div>
                </article>
                <article class="project-card" role="listitem" tabindex="0" aria-describedby="proj5-desc">
                    <div class="project-image" aria-hidden="true">
                        <img src="https://via.placeholder.com/600x400/f59e0b/ffffff?text=API" alt="" loading="lazy" />
                    </div>
                    <div class="project-content">
                        <h3 class="project-title">API Rest</h3>
                        <p id="proj5-desc" class="project-description">API para sistema de gestión de contenido con documentación Swagger.</p>
                        <div class="project-tags" aria-label="Tecnologías usadas">
                            <span class="tech-tag">Express</span>
                            <span class="tech-tag">JWT</span>
                            <span class="tech-tag">MongoDB</span>
                        </div>
                    </div>
                </article>
                <article class="project-card" role="listitem" tabindex="0" aria-describedby="proj6-desc">
                    <div class="project-image" aria-hidden="true">
                        <img src="https://via.placeholder.com/600x400/ec4899/ffffff?text=Dashboard" alt="" loading="lazy" />
                    </div>
                    <div class="project-content">
                        <h3 class="project-title">Panel de Administración</h3>
                        <p id="proj6-desc" class="project-description">Dashboard con gráficos y gestión de usuarios.</p>
                        <div class="project-tags" aria-label="Tecnologías usadas">
                            <span class="tech-tag">React</span>
                            <span class="tech-tag">Chart.js</span>
                            <span class="tech-tag">Redux</span>
                        </div>
                    </div>
                </article>
            </div>
        </section>
        <!-- Contacto -->
<section id="contact" aria-labelledby="contact-title" class="section container" tabindex="-1">
    <h2 id="contact-title">📬 Contáctame</h2>
    <div class="contact-container">
        <aside class="contact-info" aria-label="Información de contacto y redes sociales">
            <h3>Mis Redes Sociales</h3>
            <a href="https://github.com/BrayamH89" target="_blank" rel="noopener noreferrer" class="social-card" aria-label="GitHub BrayamH89">
                <div class="social-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.477 2 12c0 4.418 2.865 8.166 6.839 9.489.5.092.682-.217.682-.482 0-.237-.008-.866-.013-1.7-2.782.603-3.369-1.34-3.369-1.34-.454-1.156-1.11-1.462-1.11-1.462-.908-.62.069-.608.069-.608 1.003.07 1.531 1.027 1.531 1.027.892 1.524 2.341 1.084 2.91.828.092-.644.35-1.083.636-1.332-2.22-.253-4.555-1.11-4.555-4.943 0-1.091.39-1.984 1.029-2.683-.103-.253-.446-1.27.098-2.647 0 0 .84-.269 2.75 1.025A9.564 9.564 0 0112 6.836c.85.004 1.705.114 2.504.336 1.909-1.294 2.747-1.025 2.747-1.025.546 1.377.203 2.394.1 2.647.64.699 1.028 1.592 1.028 2.683 0 3.842-2.339 4.687-4.566 4.935.359.309.678.919.678 1.852 0 1.336-.012 2.415-.012 2.743 0 .267.18.578.688.48C19.138 20.163 22 16.418 22 12c0-5.523-4.477-10-10-10z"/>
                    </svg>
                </div>
                <div><p>BrayamH89</p></div>
            </a>
            <a href="https://www.facebook.com/profile.php?id=61576715624490" target="_blank" rel="noopener noreferrer" class="social-card" aria-label="Facebook BryamCode">
                <div class="social-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/>
                    </svg>
                </div>
                <div><p>BryamCode</p></div>
            </a>
            <a href="https://instagram.com/brayam_insta" target="_blank" rel="noopener noreferrer" class="social-card" aria-label="Instagram Brayam">
                <div class="social-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/>
                    </svg>
                </div>
                <div><p>@brayam_insta</p></div>
            </a>
            <h3>Información de Contacto</h3>
            <p>
                <a href="https://mail.google.com/mail/?view=cm&fs=1&to=hiperlifting@gmail.com" target="_blank" rel="noopener" class="flex items-center text-blue-400 hover:text-blue-600 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor" class="mr-1">
                        <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                    </svg> hiperlifting@gmail.com
                </a>
            </p>            
            <p><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor" class="inline-block mr-1"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg> Cali, Colombia</p>
            <p>
                <a href="https://wa.me/573504321214" target="_blank" rel="noopener" aria-label="Enviar mensaje a WhatsApp" class="flex items-center text-green-400 hover:text-green-600 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor" class="mr-1">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg> +57 350 432 1214
                </a>
            </p>
        </aside>
    </div>
</section>
    </main>
    <footer role="contentinfo">
        <h3>BryamCode()</h3>
        <p>"Diseño soluciones web creativas y funcionales que capturan la esencia de tu marca."</p>
        <div class="social-links" role="list" aria-label="Redes sociales">
            <a href="https://github.com/BrayamH89" class="social-link" aria-label="GitHub" target="_blank" rel="noopener" role="listitem">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.477 2 12c0 4.418 2.865 8.166 6.839 9.489.5.092.682-.217.682-.482 0-.237-.008-.866-.013-1.7-2.782.603-3.369-1.34-3.369-1.34-.454-1.156-1.11-1.462-1.11-1.462-.908-.62.069-.608.069-.608 1.003.07 1.531 1.027 1.531 1.027.892 1.524 2.341 1.084 2.91.828.092-.644.35-1.083.636-1.332-2.22-.253-4.555-1.11-4.555-4.943 0-1.091.39-1.984 1.029-2.683-.103-.253-.446-1.27.098-2.647 0 0 .84-.269 2.75 1.025A9.564 9.564 0 0112 6.836c.85.004 1.705.114 2.504.336 1.909-1.294 2.747-1.025 2.747-1.025.546 1.377.203 2.394.1 2.647.64.699 1.028 1.592 1.028 2.683 0 3.842-2.339 4.687-4.566 4.935.359.309.678.919.678 1.852 0 1.336-.012 2.415-.012 2.743 0 .267.18.578.688.48C19.138 20.163 22 16.418 22 12c0-5.523-4.477-10-10-10z"/>
                </svg>
            </a>
            <a href="https://www.facebook.com/profile.php?id=61576715624490" class="social-link" aria-label="Facebook" target="_blank" rel="noopener" role="listitem">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/>
                </svg>
            </a>
            <a href="#" class="social-link" aria-label="Twitter" target="_blank" rel="noopener" role="listitem">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/>
                </svg>
            </a>
        </div>
        <p>© <span id="year"></span> Brayam Hurtado. Todos los derechos reservados.</p>
    </footer>
    <script>
        // Actualizar año en footer
        document.getElementById('year').textContent = new Date().getFullYear();

        // Efecto scroll para header color
        const header = document.getElementById('header');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // Smooth scroll para enlaces del menú
        document.querySelectorAll('a.nav-link').forEach(link => {
            link.addEventListener('click', e => {
                e.preventDefault();
                const targetId = link.getAttribute('href').substr(1);
                const targetSection = document.getElementById(targetId);
                if(targetSection) {
                    targetSection.focus({preventScroll:true});
                    targetSection.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });

        // Animaciones al hacer scroll para skills y proyectos
        function animateOnScroll() {
            const animatables = [...document.querySelectorAll('.skill-card:not(.animate), .project-card:not(.animate)')];
            animatables.forEach(el => {
                const rect = el.getBoundingClientRect();
                if(rect.top < window.innerHeight * 0.85){
                    el.classList.add('animate');
                }
            });
        }
        window.addEventListener('scroll', animateOnScroll);
        window.addEventListener('load', animateOnScroll);

        // Formulario contacto validación básica
        const form = document.getElementById('contact-form');
        form.addEventListener('submit', function(event) {
            event.preventDefault();

            let valid = true;

            const name = form.name;
            const email = form.email;
            const message = form.message;

            // Limpia mensajes previos
            document.querySelectorAll('.error-message').forEach(e => e.style.display = 'none');
            document.getElementById('form-success').style.display = 'none';
            document.getElementById('form-error').style.display = 'none';

            // Validar nombre
            if(name.value.trim() === '') {
                valid = false;
                document.getElementById('name-error').style.display = 'block';
                name.focus();
            }

            // Validar email
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if(!emailPattern.test(email.value.trim())) {
                valid = false;
                document.getElementById('email-error').style.display = 'block';
                if(valid) email.focus();
            }

            // Validar mensaje
            if(message.value.trim() === '') {
                valid = false;
                document.getElementById('message-error').style.display = 'block';
                if(valid) message.focus();
            }
            if(!valid) return;

            // Simular envío (ajustar a backend si disponible)
            form.querySelector('button').disabled = true;
            setTimeout(() => {
                form.reset();
                document.getElementById('form-success').style.display = 'block';
                form.querySelector('button').disabled = false;
            }, 1500);
        });
    </script>
</body>
</html>




