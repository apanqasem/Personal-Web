    <div id="header">
      <img id="mugshot" onmouseover="runcode()" onmouseout="runcode()"
      alt="Apan's mugshot" src="images/apan_2021.jpg"/>
      <h1>Apan Qasem</h1>
      <h2>Associate Professor and Associate Chair</h2>
      <h2>Department of Computer Science</h2>
      <h2>Texas State University</h2>
      <h4>apan "AT" txstate &middot edu </h4>
    </div>
      <div id="separator">
	<img class="center" style="width: 730px; height: 5px;" alt="blue
      horizontal line" src="images/aquabar.jpg"/>
	<div id="mymenu">
	  <table>
	    <td><a name="index" id="selected" href="index.php">HOME</a></td>
	    <td><a name="teaching" href="teaching.php">TEACHING</a></td>
	    <td><a name="research" href="research.php">RESEARCH</a></td>
	    <td><a name="publications" href="publications.php">PUBLICATIONS</a></td>
	    <td><a name="about" href="about.php">ABOUT</a></td>
	  </table>
	</div>
	<img class="center" style="width: 730px; height: 5px;" alt="blue
      horizontal line" src="images/aquabar.jpg"/>
<script>
 function runcode() {
   if (document.getElementById("mugshot").src.match("dark"))
    document.getElementById("mugshot").src = "images/apan_2021.jpg"
  else
    document.getElementById("mugshot").src = "images/apan_dark1.jpg"
 }

</script>
      </div>
