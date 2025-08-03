<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="lightbox2-2.11.3/dist/css/lightbox.min.css">
    <title>Barber Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1"crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .box {
            transition: transform 0.3s ease;
            cursor: pointer; 
        }

        .box:hover {
            transform: scale(1.05); 
        }

        .modal {
            display: none; 
            position: fixed; 
            z-index: 1; 
            left: 0;
            top: 0;
            width: 100%;
            height: 100%; 
            overflow: auto; 
            background-color: rgba(0, 0, 0, 0.7); 
        }

        .modal-content {
            background-color: #fefefe;
            margin: 15% auto; 
            padding: 20px;
            border: 1px solid #888;
            width: 85%; 
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }

        #scrollToTopBtn {
            display: none; 
            position: fixed; 
            bottom: 20px; 
            right: 30px; 
            z-index: 99; 
            border: none; 
            outline: none; 
            background-color: black; 
            color: white; 
            cursor: pointer; 
            padding: 15px; 
            border-radius: 5px; 
            font-size: 18px; 
        }

        #scrollToTopBtn:hover {
            background-color: #3c2915;
        }

        .box {
            transition: transform 0.3s ease;
            cursor: pointer; 
            text-align: center; 
        }

    .box:hover {
        transform: scale(1.05); 
    }

    button {
        background-color: #917758; 
        color: white; 
        border: none; 
        padding: 10px 20px; 
        border-radius: 5px; 
        cursor: pointer; 
        margin-top: 10px; 
        transition: background-color 0.3s, transform 0.2s;
    }

    button:hover {
        background-color: #3c2915; 
        transform: scale(1.05);
    }

    .custom-modal {
            display: none; 
            position: fixed; 
            z-index: 1; 
            left: 0;
            top: 0;
            width: 100%;
            height: 100%; 
            overflow: auto; 
            background-color: rgba(0, 0, 0, 0.7); 
        }

        .custom-modal-content {
            background-color: #fefefe;
            margin: 15% auto; 
            padding: 20px;
            border: 1px solid #888;
            width: 80%; 
        }

        .close-hamburger-modal {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .close-hamburger-modal:hover,
        .close-hamburger-modal:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <section id="home" class="home">
        <header class="header">
            <nav class="nav navbar navbar-expand-lg bg-body-tertiary navbar-light">
                <div class="container-fluid">
                    <button class="navbar-toggler" type="button" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <div class="d-flex justify-content-center w-100"> 
                            <ul class="navbar-nav mb-2 mb-lg-0"> 
                                <li class="nav-item"><a href="#home" class="nav-link">Home</a></li>
                                <li class="nav-item"><a href="javascript:void(0);" class="nav-link" onclick="openModal('login_admin.php')">Administração</a></li>
                                <li class="nav-item"><a href="#services" class="nav-link">Serviços</a></li>
                                <li class="nav-item"><a href="#gallery" class="nav-link">Galeria</a></li>
                                <li class="nav-item"><a href="#appointment" class="nav-link">Agendamento</a></li>
                                <li class="nav-item"><a href="#location" class="nav-link">Localização</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>
            <div class="text-center logo-container"> 
                <span class="logo"><img src="image/logo.png" alt="Barber Shop"></span> 
            </div>
        </header>

        <div class="banner">
            <span class="slogan1">Profissionalismo e Excelência</span>
            <h1>Barber Shop</h1>
            <span class="slogan2">O melhor lugar para cuidar do seu estilo</span>
            <img src="image/much-img.png" alt="Barber Shop">
        </div>
    </section>

    <section id="about" class="about">
        <div class="container">
            <div class="timing">
                <div class="overlay">
                    <img src="image/classic-cut.png" alt="Horários" class="icon-cut">
                    <h3>Horários</h3>

                    <div class="text">
                        <h4>Segunda-feira à Sexta-feira</h4>
                        <span>09:00 AM - 17:00 PM</span>
                    </div>

                    <div class="text">
                        <h4>Sábado</h4>
                        <span>09:00 AM - 14:00 PM</span>
                    </div>

                    <div class="text">
                        <h4>Domingo</h4>
                        <span>Fechado</span>
                    </div>

                    <br>
                    <img src="image/loc-ic.png" alt="Localização">
                    <span>Rua da Matrix, 33</span>
                    <br>
                    <img src="image/phone-ic.png" alt="Telefone">
                    <span>(11) 9999-9999</span>
                </div>
            </div>

            <div class="experience">
            <span>Uma história única</span>
                <h2>52 anos de experiência</h2>

                <div class="text">
                    <div>
                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Repudiandae velit temporibus ad aut. Voluptate blanditiis dolore aliquid quae hic fuga, sequi quod, natus magni velit unde eligendi vero necessitatibus quis.</p>
                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Repudiandae velit temporibus ad aut. Voluptate blanditiis dolore aliquid quae hic fuga, sequi quod, natus magni velit unde eligendi vero necessitatibus quis.</p>
                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Repudiandae velit temporibus ad aut. Voluptate blanditiis dolore aliquid quae hic fuga, sequi quod, natus magni velit unde eligendi vero necessitatibus quis.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="services" class="services">
        <div class="container">
            <h2>Nossos Serviços</h2>
            <img src="image/heading-ic.png" alt="Nossos Serviços">

            <div class="boxes">
                <div class="box">
                    <img src="image/classic-cut.png" alt="classic Cut">
                    <h4>Produtos para Cabelo</h4>
                    <img src="image/head-line-ic.png" alt="Separador">
                    <p>
                        Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aut distinctio rerum qui neque delectus mollitia in dolore labore. Et vero, inventore incidunt omnis corporis voluptate quae molestiae. Mollitia, inventore dicta!
                    </p>
                </div>

                <div class="box">
                    <img src="image/clipper-cut.png" alt="clipper Cut">
                    <h4>Produtos para Barba</h4>
                    <img src="image/head-line-ic.png" alt="Separador">
                    <p>
                        Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aut distinctio rerum qui neque delectus mollitia in dolore labore. Et vero, inventore incidunt omnis corporis voluptate quae molestiae. Mollitia, inventore dicta!
                    </p>
                </div>

                <div class="box">
                    <img src="image/razoe-shaver.png" alt="Razoe Shaver">
                    <h4>Produtos para Pele</h4>
                    <img src="image/head-line-ic.png" alt="Separador">
                    <p>
                        Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aut distinctio rerum qui neque delectus mollitia in dolore labore. Et vero, inventore incidunt omnis corporis voluptate quae molestiae. Mollitia, inventore dicta!
                    </p>
                </div>
            </div>

            <div class="button-container">
                <button onclick="openModal('produtos.php')">Encomendar Produtos</button>
            </div>
        </div>
    </section>

<section id="appointment" class="appointment">
        <div class="container">
            <h2>Faça um Agendamento</h2>
            <img src="image/heading-ic-white.png" alt="faça um agendamento">

            <form action="processar_agendamento.php" method="POST" id="agendamentoForm">
                <div class="personal-data">
                    <div class="input-wrapper">
                        <label class="form-label">Nome *</label>
                        <input type="text" class="form-control" placeholder="Digite seu nome" id="nome" name="nome" required>
                    </div>
                    <div class="input-wrapper">
                        <label class="form-label">Email *</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="nome@gmail.pt" required>
                    </div>
                    <div class="input-wrapper">
                        <label class="form-label">Telemóvel *</label>
                        <input type="tel" class="form-control" id="telemovel" name="telemovel" placeholder="999999999" required>
                    </div>
                    <div class="input-wrapper">
                        <label>Tipo de serviço *</label>
                        <select name="tipo_servico" id="tipo_servico" required>
                            <option value="">--Escolhe aqui--</option>    
                            <option value="corte de cabelo">Corte de Cabelo</option>
                            <option value="corte de barba">Corte de Barba</option>
                            <option value="corte de cabelo/barba">Corte de Cabelo/Barba</option>
                            <option value="encomenda de produto">Encomenda de Produtos</option>
                        </select>
                    </div>
                </div>

                <div class="input-wrapper">
                    <label>Mensagem:</label>
                    <textarea name="mensagem" id="mensagem" placeholder="Digite sua mensagem aqui..."></textarea>
                    <p style="color: white;">(*) Os campos marcados com um asterisco são obrigatórios</p>
                </div>

                <div class="buttondiv">
                    <button type="submit" id="button">Enviar</button>
                </div>
            </form>

            <div id="responseMessage" class="success" style="color: green; margin-top: 20px;"></div>
            <div id="errorMessage" class="error" style="color: red; margin-top: 20px;"></div>
        </div>
    </section>

    <section id="gallery" class="gallery">
        <div class="container">
            <h2>Galeria de Fotos</h2>
            <img src="image/heading-ic.png" alt="Galeria de Fotos">

            <div class="gallery-wrapper">
                <div>
                    <a class="example-image-link" href="image/gallery-img1.png" data-lightbox="example-1">
                        <img src="image/gallery-img1.png" alt="Galeria">
                    </a>
                </div>
                <div>
                    <a class="example-image-link" href="image/gallery-img2.png" data-lightbox="example-2">
                        <img src="image/gallery-img2.png" alt="Galeria">
                    </a>
                </div>
                <div>
                    <a class="example-image-link" href="image/gallery-img3.png" data-lightbox="example-3">
                        <img src="image/gallery-img3.png" alt="Galeria">
                    </a>
                </div>
                <div>
                    <a class="example-image-link" href="image/gallery-img4.png" data-lightbox="example-4">
                        <img src="image/gallery-img4.png" alt="Galeria">
                    </a>
                </div>
                <div>
                    <a class="example-image-link" href="image/gallery-img5.png" data-lightbox="example-5">
                        <img src="image/gallery-img5.png" alt="Galeria">
                    </a>
                </div>
                <div>
                    <a class="example-image-link" href="image/gallery-img6.png" data-lightbox="example-6">
                        <img src="image/gallery-img6.png" alt="Galeria">
                    </a>
                </div>
                <div>
                    <a class="example-image-link" href="image/gallery-img7.png" data-lightbox="example-7">
                        <img src="image/gallery-img7.png" alt="Galeria">
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section id="location" class="location">
        <div class="container">
            <div class="head">
                <div class="info">
                    <div class="icon">
                        <img src="image/map-img1.png" alt="Localização">
                    </div>
                    <div class="text">
                        <span>Localização</span>
                        <span>Rua da Matrix, 33</span>
                    </div>
                </div>
                <div class="info">
                    <div class="icon">
                        <img src="image/map-img2.png" alt="Localização">
                    </div>
                    <div class="text">
                        <span>Telefone</span>
                        <span>(11) 9999-9999</span>
                    </div>
                </div>

                <div class="info">
                    <div class="icon">
                        <img src="image/map-img3.png" alt="Localização">
                    </div>
                    <div class="text">
                        <span>E-mail</span>
                        <span>contato@barbershop.com</span>
                    </div>
                </div>

                <div class="info">
                    <div class="icon">
                        <img src="image/map-img4.png" alt="Localização">
                    </div>
                    <div class="text">
                        <span>Horário</span>
                        <span>Seg. à Sex.: 9AM às 17PM</span>
                    </div>
                </div>
            </div>

            <div class="map">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d12447.74805139098!2d-9.161244912841797!3d38.742207600000015!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f131!3m3!1m2!1s0xd193356c62818eb%3A0xc928430b1e07bb40!2sGolden%20Hands%20Barber%20Shop!5e0!3m2!1spt-PT!2spt!4v1737579579911!5m2!1spt-PT!2spt" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </section>

    <footer class="footer">
        © 2021 Barber Shop - Todos os direitos reservados
    </footer>

    <button id="scrollToTopBtn" title="Voltar ao topo">↑</button>

    <div id="myModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <iframe id="modalIframe" src="" style="width: 100%; height: 500px; border: none;"></iframe>
        </div>
    </div>

    <div id="hamburgerModal" class="custom-modal">
        <div class="custom-modal-content">
            <span class="close-hamburger-modal">&times;</span>
            <ul class="navbar-nav">
                <li class="nav-item"><a href="#home" class="nav-link">Home</a></li>
                <li class="nav-item"><a href="javascript:void(0);" class="nav-link" onclick="openModal('login_admin.php')">Administração</a></li>
                <li class="nav-item"><a href="#services" class="nav-link">Serviços</a></li>
                <li class="nav-item"><a href="#gallery" class="nav-link">Galeria</a></li>
                <li class="nav-item"><a href="#appointment" class="nav-link">Agendamento</a></li>
                <li class="nav-item"><a href="#location" class="nav-link">Localização</a></li>
            </ul>
        </div>
    </div>

    
    <script>
     
        let scrollToTopBtn = document.getElementById("scrollToTopBtn");

        window.onscroll = function() {
            if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
                scrollToTopBtn.style.display = "block"; 
            } else {
                scrollToTopBtn.style.display = "none";
            }
        };

        scrollToTopBtn.onclick = function() {
            window.scrollTo({
                top: 0,
                behavior: "smooth" 
            });
        };

        function openModal(page) {
            document.getElementById("modalIframe").src = page; 
            document.getElementById("myModal").style.display = "block";
        }

        document.getElementsByClassName("close")[0].onclick = function() {
            document.getElementById("myModal").style.display = "none"; 
            document.getElementById("modalIframe").src = ""; 
        }

        window.onclick = function(event) {
            if (event.target == document.getElementById("myModal")) {
                document.getElementById("myModal").style.display = "none"; 
                document.getElementById("modalIframe").src = ""; 
            }
        }

        document.getElementById('agendamentoForm').addEventListener('submit', function(event) {
            event.preventDefault(); 

            const nome = document.getElementById('nome').value;
            const email = document.getElementById('email').value;
            const telemovel = document.getElementById('telemovel').value;
            const tipoServico = document.getElementById('tipo_servico').value;
            const mensagem = document.getElementById('mensagem').value;

            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                document.getElementById('errorMessage').innerText = 'Por favor, insira um e-mail válido.';
                return; 
            }

            const telemovelRegex = /^\d{9}$/; 
            if (!telemovelRegex.test(telemovel)) {
                document.getElementById('errorMessage').innerText = 'Por favor, insira um número de telemóvel válido (9 dígitos).';
                return; 
            }

            const formData = new FormData(this);
            fetch('processar_agendamento.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json()) 
            .then(data => {
                document.getElementById('responseMessage').innerText = data.message;
            })
            .catch(error => {
                console.error('Erro:', error);
                document.getElementById('responseMessage').innerText = 'Ocorreu um erro ao processar o agendamento.';
            });
        });

         document.querySelectorAll('.nav a').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault(); 

                const targetId = this.getAttribute('href'); 
                const targetElement = document.querySelector(targetId); 

                targetElement.scrollIntoView({
                    behavior: 'smooth' 
                });
            });
        });

        function openHamburgerModal() {
            document.getElementById("hamburgerModal").style.display = "block";
        }

        function closeHamburgerModal() {
            document.getElementById("hamburgerModal").style.display = "none";
        }

        document.querySelector('.navbar-toggler').addEventListener('click', openHamburgerModal);

        document.getElementsByClassName("close-hamburger-modal")[0].onclick = closeHamburgerModal;

        window.onclick = function(event) {
            if (event.target == document.getElementById("hamburgerModal")) {
                closeHamburgerModal();
            }
        }

        window.addEventListener('resize', function() {
            if (window.innerWidth > 992) {
                closeHamburgerModal();
            }
        });
        
    </script>

    <script src="lightbox2-2.11.3/dist/js/lightbox-plus-jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.bundle.min.js" integrity="sha384-ygbV9kiqUc6oa4msXn9868pTtWMgiQaeYH7/t7LECLbyPA2x65Kgf80OJFdroafW"crossorigin="anonymous"></script>
    
</body>
</html>