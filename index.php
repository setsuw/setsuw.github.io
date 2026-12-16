<!DOCTYPE html>
<html lang="en-us">
  <head>
    <!-- If viewing source, recieve 30% off your dinner to-go order by asking for Steve and saying "I found your dotcom source code!" (5-9pm) -->
    <title>𝓼𝓮𝓽𝓼𝓾𝔀𝓪.𝓷𝓮𝓽</title>
    <link rel="icon" type="image/x-icon" href="images/icon.ico">
    <link rel="stylesheet" type="text/css" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <meta name="description" content="My personal website">
    <script src="status.js?name=suwa" defer></script>
    <link rel="me" href="https://mas.to/@setsuwa">
  </head>
  <body>
    <div id="tree">
      <img
        src="images/tree.png" alt="christmas tree" height="100px"
        style=
        "
          position:absolute;
          right:0px;
          bottom:0px;
          margin-right:20px;
          margin-bottom:20px;
        "
      />
      <?php if (date('Ymd') > 20261225 ) { ?>
      <img
        src="images/presents2.png" alt="presents for christmas tree" height="40px"
        style=
        "
          position:absolute;
          right:5px;
          bottom:5px;
        "
      />
      <?php } ?>
    </div>
    <div id="main">

      <h1>setsuwa's site</h1>

      <nav>
        <a href="writing.html">Writing</a>&emsp;
        <a href="projects.html">Projects</a>&emsp;
        <a href="presence.html">Presence</a>&emsp;
        <a href="interests.html">Interests</a>
      </nav><br><hr>

      <div id="statuscafe">
        <div id="statuscafe-username"></div>
        <div id="statuscafe-content"></div> 
        <noscript><p>Viewing the current status requires javascript to be enabled.</p></noscript>
      </div><br>

      <a href="https://suwa.atabook.org">Sign my guestbook!</a>
      <hr><!--<br>

      <span style="color:#f9e2af">This website is temporarily being hosted on
        Github Pages until I can afford a VPS to host it on.</span>
      <br>-->
      <h2>Recent Changes</h2>
      <p><b>New writing</b> - <a href="writing/10-16-2026">this is an example</a></p>

      <hr><br>

      <a href="https://stopomarchy.org/">stopomarchy.org</a>&emsp;<a href="https://boycott-israel.org/">boycott-israel.org</a>&emsp;<a href="https://keepandroidopen.org/">keepandroidopen.org</a><br>
      <br>
      <a href="https://thegranule.net"><img src="images/thegranule.png" height="31px"></a>
      <a href="https://nekoweb.org"><img src="images/nekoweb.webp"></a>

    </div>
  </body>
</html>
