

<!DOCTYPE html>
<html lang="en">

<head>


    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tata Motors Officials</title>
    
</head>

<body>


<?php include'navbar.php';?>
    </ul>
    </li>
    </ul>
    </div>
    </div>
    </nav>
    <video style="margin-top: -2rem;" autoplay loop muted src="./safari.mp4" width="100%"> </video>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Card Layout</title>
   <style>

/* nav {
              background-color: #444;
              padding: 10px;
              text-align: center;
          }
          nav a {
              color: #444;
              margin: 0 15px;
              text-decoration: none;
              font-weight: bold;
          } */




        
        #cards-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
            padding: 20px;
            height: 100vh;
            background-color: #f5f5f5;
        }

        .card {
            height: 300px;
            width: 300px;
            border-radius: 20px;
            background-size: cover;
            background-position: center;
            overflow: hidden;
            transition: all ease 0.6s;
            position: relative;
        }

        #card1 {
            background-image: url('./Altroz\ card\ 1.png');
        }

        #card2 {
            background-image: url('./ratan-tata1.jpg');
        }

        #card3 {
            background-image: url('./harrier\ card\ 1.png');
        }

        .overlay {
            height: 100%;
            width: 100%;
            background-color: rgba(184, 228, 8, 0.8);
            /* Semi-transparent overlay */
            background-image: url("./harrier\ back.jpg");
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            opacity: 0;
            transition: all ease 0.6s;
            position: absolute;
            top: 0;
            left: 0;
        }

        .overlay h4 {
            color: #fff;
            font-size: 24px;
            text-transform: uppercase;
            font-weight: 800;
        }

        .overlay p {
            color: #fff;
            font-size: 16px;
        }

        .card:hover .overlay {
            opacity: 1;
        }

        .card:hover {
            transform: scale(1.05);
            /* Slight scaling on hover */

        }
    </style>
    </head>

    <body>

        <div id="cards-container">
            <div class="card" id="card1">
                <div class="overlay">
                    <h4>Cars!</h4>
                    <p>This is Tata Motors</p>

                </div>
            </div>

            <div class="card" id="card2">
                <div class="overlay">
                    <h4>Another Car</h4>
                    <p>Great performance and design</p>
                </div>
            </div>

            <div class="card" id="card3">
                <div class="overlay">
                    <h4>More Cars</h4>
                    <p>Reliable and efficient</p>
                </div>
            </div>
        </div>




        <img src="../Tata motors/tata website home page.png" height="50%" width="100%">
        <!DOCTYPE html>
        <html lang="en">

        <head>

<style>footer {
    background-color: #333;
    color: white;
    text-align: center;
    padding: 10px 0;
    margin-top: 20px;
}</style>



<footer>
    <p>© 2025 Tata Motors Officials | All Rights Reserved</p>
</footer>


    </body>

</html>

