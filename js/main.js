/**
 * Huellitas & Co. - Scripts Principales y Validaciones
 */

document.addEventListener('DOMContentLoaded', () => {
    
    // -------------------------------------------------------------
    // 1. Menú de Navegación Responsive
    // -------------------------------------------------------------
    const menuToggle = document.querySelector('.menu-toggle');
    const navMenu = document.querySelector('.nav-menu');
    
    if (menuToggle && navMenu) {
        menuToggle.addEventListener('click', () => {
            navMenu.classList.toggle('active');
            
            // Animación del botón hamburguesa
            const spans = menuToggle.querySelectorAll('span');
            spans[0].style.transform = navMenu.classList.contains('active') ? 'rotate(45deg) translate(6px, 6px)' : 'none';
            spans[1].style.opacity = navMenu.classList.contains('active') ? '0' : '1';
            spans[2].style.transform = navMenu.classList.contains('active') ? 'rotate(-45deg) translate(5px, -5px)' : 'none';
        });
    }

    // -------------------------------------------------------------
    // 2. Previsualización de Imagen de Perfil (Registro)
    // -------------------------------------------------------------
    const avatarInput = document.getElementById('avatar-input');
    const avatarPreview = document.getElementById('avatar-preview');
    
    if (avatarInput && avatarPreview) {
        avatarInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    avatarPreview.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // -------------------------------------------------------------
    // 3. Validaciones de Formularios en Frontend
    // -------------------------------------------------------------
    
    // Función auxiliar para mostrar errores
    const showError = (input, message) => {
        const group = input.closest('.form-group');
        const errorMsg = group.querySelector('.form-error-msg');
        input.classList.remove('success');
        input.classList.add('error');
        if (errorMsg) {
            errorMsg.innerText = message;
            errorMsg.style.display = 'block';
        }
    };

    // Función auxiliar para quitar errores
    const showSuccess = (input) => {
        const group = input.closest('.form-group');
        const errorMsg = group.querySelector('.form-error-msg');
        input.classList.remove('error');
        input.classList.add('success');
        if (errorMsg) {
            errorMsg.style.display = 'none';
        }
    };

    // Validación de correo electrónico
    const isValidEmail = (email) => {
        const re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
        return re.test(String(email).toLowerCase());
    };

    // Validar Formulario de Registro
    const registerForm = document.getElementById('register-form');
    if (registerForm) {
        registerForm.addEventListener('submit', (e) => {
            let hasErrors = false;
            
            const nombre = document.getElementById('nombre');
            const email = document.getElementById('email');
            const password = document.getElementById('password');
            const confirmPassword = document.getElementById('confirm_password');

            // Validar Nombre
            if (nombre.value.trim() === '') {
                showError(nombre, 'El nombre completo es obligatorio.');
                hasErrors = true;
            } else {
                showSuccess(nombre);
            }

            // Validar Email
            if (email.value.trim() === '') {
                showError(email, 'El correo electrónico es obligatorio.');
                hasErrors = true;
            } else if (!isValidEmail(email.value)) {
                showError(email, 'Ingresa un formato de correo electrónico válido.');
                hasErrors = true;
            } else {
                showSuccess(email);
            }

            // Validar Contraseña
            if (password.value.trim() === '') {
                showError(password, 'La contraseña es obligatoria.');
                hasErrors = true;
            } else if (password.value.length < 8) {
                showError(password, 'La contraseña debe tener al menos 8 caracteres.');
                hasErrors = true;
            } else {
                showSuccess(password);
            }

            // Validar Confirmación de Contraseña
            if (confirmPassword.value.trim() === '') {
                showError(confirmPassword, 'Confirma tu contraseña.');
                hasErrors = true;
            } else if (confirmPassword.value !== password.value) {
                showError(confirmPassword, 'Las contraseñas ingresadas no coinciden.');
                hasErrors = true;
            } else {
                showSuccess(confirmPassword);
            }

            if (hasErrors) {
                e.preventDefault();
            }
        });
    }

    // Validar Formulario de Login
    const loginForm = document.getElementById('login-form');
    if (loginForm) {
        loginForm.addEventListener('submit', (e) => {
            let hasErrors = false;
            
            const email = document.getElementById('email');
            const password = document.getElementById('password');
            const captcha = document.getElementById('captcha-answer');
            const captchaCorrect = document.getElementById('captcha-correct');

            // Validar Email
            if (email.value.trim() === '') {
                showError(email, 'El correo electrónico es obligatorio.');
                hasErrors = true;
            } else if (!isValidEmail(email.value)) {
                showError(email, 'Ingresa un correo electrónico válido.');
                hasErrors = true;
            } else {
                showSuccess(email);
            }

            // Validar Contraseña
            if (password.value.trim() === '') {
                showError(password, 'La contraseña es obligatoria.');
                hasErrors = true;
            } else if (password.value.length < 8) {
                showError(password, 'La contraseña debe tener al menos 8 caracteres.');
                hasErrors = true;
            } else {
                showSuccess(password);
            }

            // Validar Captcha
            if (captcha && captchaCorrect) {
                if (captcha.value.trim() === '') {
                    showError(captcha, 'Por favor, resuelve la suma de verificación.');
                    hasErrors = true;
                } else if (parseInt(captcha.value) !== parseInt(captchaCorrect.value)) {
                    showError(captcha, 'El resultado de la verificación es incorrecto.');
                    hasErrors = true;
                } else {
                    showSuccess(captcha);
                }
            }

            if (hasErrors) {
                e.preventDefault();
            }
        });
    }

    // Validar Formulario de Contacto
    const contactForm = document.getElementById('contact-form');
    if (contactForm) {
        contactForm.addEventListener('submit', (e) => {
            let hasErrors = false;
            const nombre = document.getElementById('nombre');
            const email = document.getElementById('email');
            const asunto = document.getElementById('asunto');
            const mensaje = document.getElementById('mensaje');

            if (nombre.value.trim() === '') {
                showError(nombre, 'Escribe tu nombre completo.');
                hasErrors = true;
            } else {
                showSuccess(nombre);
            }

            if (email.value.trim() === '') {
                showError(email, 'Ingresa tu correo para responderte.');
                hasErrors = true;
            } else if (!isValidEmail(email.value)) {
                showError(email, 'Formato de correo no válido.');
                hasErrors = true;
            } else {
                showSuccess(email);
            }

            if (asunto.value.trim() === '') {
                showError(asunto, 'Ingresa el asunto de tu consulta.');
                hasErrors = true;
            } else {
                showSuccess(asunto);
            }

            if (mensaje.value.trim() === '') {
                showError(mensaje, 'El mensaje no puede estar vacío.');
                hasErrors = true;
            } else {
                showSuccess(mensaje);
            }

            if (hasErrors) {
                e.preventDefault();
            }
        });
    }

    // -------------------------------------------------------------
    // 4. Preguntas Frecuentes (FAQ Accordion)
    // -------------------------------------------------------------
    const faqQuestions = document.querySelectorAll('.faq-question');
    faqQuestions.forEach(question => {
        question.addEventListener('click', () => {
            const item = question.parentElement;
            
            // Cerrar otros abiertos
            document.querySelectorAll('.faq-item').forEach(otherItem => {
                if (otherItem !== item) {
                    otherItem.classList.remove('active');
                }
            });
            
            item.classList.toggle('active');
        });
    });

    // -------------------------------------------------------------
    // 5. Filtrado en Galería de Mascotas
    // -------------------------------------------------------------
    const filterButtons = document.querySelectorAll('.filter-btn');
    const galleryCards = document.querySelectorAll('.gallery-card');

    if (filterButtons.length > 0 && galleryCards.length > 0) {
        filterButtons.forEach(button => {
            button.addEventListener('click', () => {
                // Remover clase activa
                filterButtons.forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');

                const filter = button.getAttribute('data-filter');

                galleryCards.forEach(card => {
                    if (filter === 'all' || card.getAttribute('data-category') === filter) {
                        card.style.display = 'block';
                        // Pequeña animación de entrada
                        card.style.opacity = '0';
                        setTimeout(() => {
                            card.style.opacity = '1';
                            card.style.transition = 'opacity 0.4s ease';
                        }, 50);
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });
    }

    // -------------------------------------------------------------
    // 6. Buscador Interno del Sitio (Búsqueda en tiempo real)
    // -------------------------------------------------------------
    const headerSearch = document.getElementById('site-search');
    if (headerSearch) {
        headerSearch.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            
            // Buscar en tarjetas (gallery-card, tip-card, feature-card, sitemap-item-link)
            const searchableElements = document.querySelectorAll('.gallery-card, .tip-card, .feature-card, .sitemap-item-link, .faq-item');
            
            if (query === '') {
                searchableElements.forEach(el => {
                    el.style.display = '';
                    el.style.opacity = '1';
                });
                return;
            }

            searchableElements.forEach(el => {
                const text = el.innerText.toLowerCase();
                if (text.includes(query)) {
                    el.style.display = '';
                    el.style.opacity = '1';
                } else {
                    el.style.display = 'none';
                }
            });
        });
    }

    // -------------------------------------------------------------
    // 7. Simulación de Chat de Mascotas Interactivo
    // -------------------------------------------------------------
    const chatInput = document.getElementById('chat-msg-input');
    const chatSendBtn = document.getElementById('chat-send-btn');
    const chatMessages = document.getElementById('chat-messages-container');

    if (chatMessages && chatInput && chatSendBtn) {
        const scrollToBottom = () => {
            chatMessages.scrollTop = chatMessages.scrollHeight;
        };

        const appendMessage = (text, sender) => {
            const now = new Date();
            const timeStr = now.getHours().toString().padStart(2, '0') + ':' + now.getMinutes().toString().padStart(2, '0');
            
            const bubble = document.createElement('div');
            bubble.className = `chat-bubble ${sender} fade-in`;
            bubble.innerHTML = `
                ${text}
                <span class="chat-time">${timeStr}</span>
            `;
            chatMessages.appendChild(bubble);
            scrollToBottom();
        };

        // Respuestas automáticas simuladas para el Asesor de Mascotas
        const botReplies = [
            "¡Hola! Soy tu asistente de mascotas. ¿Tienes alguna pregunta sobre el cuidado de perros, gatos o alimentación?",
            "Para los cachorros, es vital mantener una dieta balanceada rica en proteínas y vacunarlos a partir de las 6-8 semanas.",
            "Recuerda que el chocolate, las uvas y la cebolla son altamente tóxicos para los perros.",
            "Para cepillar a tu gato de manera efectiva, usa un cepillo de cerdas suaves y hazlo siempre en la dirección de crecimiento del pelo.",
            "El ejercicio diario de 30 a 60 minutos ayuda a prevenir la ansiedad y problemas de comportamiento en perros.",
            "Si notas desgana, pérdida de apetito o cambios en la hidratación de tu mascota, te recomiendo agendar una visita al veterinario pronto.",
            "¡Me alegra poder ayudarte! No olvides visitar nuestra sección de 'Cuidados y consejos' para más información detallada."
        ];

        let botReplyIndex = 0;

        const handleSendMessage = () => {
            const messageText = chatInput.value.trim();
            if (messageText === '') return;

            // Mensaje de usuario
            appendMessage(messageText, 'user');
            chatInput.value = '';

            // Respuesta simulada del bot
            setTimeout(() => {
                const botResponse = botReplies[botReplyIndex];
                appendMessage(botResponse, 'bot');
                botReplyIndex = (botReplyIndex + 1) % botReplies.length;
            }, 1000);
        };

        chatSendBtn.addEventListener('click', handleSendMessage);
        chatInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                handleSendMessage();
            }
        });

        // Asegurar scroll inicial
        scrollToBottom();
    }
});
