<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
<link rel="stylesheet" type="text/css" href="css/style.css" />
<link rel="stylesheet" type="text/css" href="css/color.css" />
    <script src="jquery-1.11.1.min.js"></script>
    <script language="javascript" type="text/javascript">
      $(document).ready(function() {
            var str = location.href.toLowerCase()
      $("#mymenu a").each(function() {
      if (str.indexOf(this.name.toLowerCase()) > -1 ) {
      $("a.selected").removeClass("selected")
      $(this).addClass("selected")
      }
      })
      })
    </script> 
    
