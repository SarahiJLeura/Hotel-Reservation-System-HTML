<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">       
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <style>
            
            .img-encabezado{ 
                background-image: url(assets/multimedia/pictures/rooms/hotel-rooms-3.jpg);
            }
            .container-contenido{
                margin: 100px 15%;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                text-align: center;
            }
            .container-video{
                margin-top: 20px;
                width: 100%;
            }
            #my-video{ width: 90%;}
            #play-btn{ 
                position: absolute;
                top: 135%; left: 50%;
                translate: (135%, 50%);
                border-radius: 60px;
                border: none;
            }

            .container-characteristics{
                margin-top: 100px;
                display: flex;
                flex-wrap: wrap;
                justify-content: space-between;
                gap: 30px;
            }

            .characteristics{
                width: 30%;
                border: 1px solid #d9d9d9;
                border-radius: 5px;
                transition: background-color 0.3s ease;
            }
            .characteristics:hover img{filter: brightness(0) invert(1);}
            .characteristics:hover{
                background-color: #dba765;
                color: #fff;
            }

            @media screen and (min-width: 681px) and (max-width: 1024px){
                #my-video{ width: 100%;}
                #play-btn{
                    top: 145%; left: 47%;
                    translate: (145%, 47%);
                }
                .container-contenido{ margin: 100px 5%;}
                .container-contenido p{width: 80%;}
                .characteristics{width: 85%;}
                .characteristics p{ width: 90%; margin: auto;}
                .container-characteristics{align-items: center; flex-direction: column;}
            }

            @media screen and (min-width: 0px) and (max-width: 680px){
                #my-video{ width: 100%;}
                #play-btn{
                    top: 136%; left: 45%;
                    translate: (136%, 45%);
                }
                .container-contenido{ margin: 80px 5%;}
                .container-contenido p{width: 80%;}
                .characteristics{width: 90%;}
                .characteristics p{ width: 90%; margin: auto;}
                .container-characteristics{align-items: center; flex-direction: column;}
            }
        </style>

        <title>ABOUT PAGE</title>
    </head>
    <body>
        <?php include 'header.php'; ?>

        <div class="encabezado">
            <div class="img-encabezado"></div>
            <div class="overlay"></div>
            <div class="titulo-encab"><h1 style="font-weight: bold;">About Us</h1></div>
        </div>

        <div class="container-contenido">
            <h4>ABOUT US</h4>
            <h1 style="font-family: serif;">Since 8+ Years</h1>
            <p>
                Ut condimentum magna ut augue elementum ornare. 
                Fusce posuere massa vitae maximus posuere. Mauris sagittis consectetur vulputate. 
                Curabitur commodo est quis felis porttitor eleifend. Sed efficitur sem mi, et feugiat lorem scelerisque awesome hotel booking website for you.
            </p>
            <div class="container-video">
                <video id="my-video">
                    <source src="assets/multimedia/videos/video_hotel.mp4" type="video/mp4">
                    Ocurrio un error
                </video>
                <button id="play-btn"><img src="assets/multimedia/pictures/icons/play_circle_50dp.svg"></button>
            </div>

            <div class="container-characteristics">
                <div class="characteristics">
                    <img src="assets/multimedia/pictures/icons/language.svg" width="50px">
                    <h3>Best Location</h3>
                    <p>Lorem ipsum dolor sit amet consec adipiscing elit, sed do eiusmod an tempor incididunt</p>
                </div>
                <div class="characteristics">
                    <img src="assets/multimedia/pictures/icons/schedule_50dp.svg" width="50px">
                    <h3>Best Location</h3>
                    <p>Lorem ipsum dolor sit amet consec adipiscing elit, sed do eiusmod an tempor incididunt</p>
                </div>
                <div class="characteristics">
                    <img src="assets/multimedia/pictures/icons/featured_seasonal_and_gifts_50dp.svg" width="50px">
                    <h3>Best Location</h3>
                    <p>Lorem ipsum dolor sit amet consec adipiscing elit, sed do eiusmod an tempor incididunt</p>
                </div>
                <div class="characteristics">
                    <img src="assets/multimedia/pictures/icons/star_50dp.svg" width="50px">
                    <h3>Best Location</h3>
                    <p>Lorem ipsum dolor sit amet consec adipiscing elit, sed do eiusmod an tempor incididunt</p>
                </div>
                <div class="characteristics">
                    <img src="assets/multimedia/pictures/icons/calendar_today_50dp.svg" width="50px">
                    <h3>Best Location</h3>
                    <p>Lorem ipsum dolor sit amet consec adipiscing elit, sed do eiusmod an tempor incididunt</p>
                </div>
                <div class="characteristics">
                    <img src="assets/multimedia/pictures/icons/language.svg" width="50px">
                    <h3>Best Location</h3>
                    <p>Lorem ipsum dolor sit amet consec adipiscing elit, sed do eiusmod an tempor incididunt</p>
                </div>
            </div>
            
        </div>

        <?php include 'footer.php'; ?>

        <script>
            /**
             * REPRODUCIR VIDEO --> ABOUT US
            **/
            document.addEventListener('DOMContentLoaded', () => {

                const playButton = document.getElementById('play-btn');
                const video = document.getElementById('my-video');

                if (playButton && video) {
                    playButton.addEventListener('click', () => {
                        if (video.paused) {
                            video.play();
                        } else {
                            video.pause();
                        }
                        playButton.style.display = 'none';
                    });

                    video.addEventListener('ended', () => {
                        playButton.style.display = 'block';
                    });
                } else {
                    console.error('No se encontraron los elementos del DOM.');
                }
            });
        </script>

    </body>
</html>