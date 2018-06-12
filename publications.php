<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.1//EN" "http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en">
  <head>
    <title>Apan Qasem - Publications</title>
    <!-- include for the common stylesheets and others -->
    <?php include 'head_includes.php'; ?>

    <script type="text/javascript">
        $(document).ready(function() {
            /* ajax requests to get html and appending the received html */
            articles = $.ajax("article_entries.html")
            articles.done(function(data) {
                $("#articles").append(data)
            })
            articles.fail(function() {
                alert('A server error has occured!')
            })

            proceedings = $.ajax("proceedings_entries.html")
            proceedings.done(function(data) {
                $("#proceedings").append(data)
            })
            proceedings.fail(function() {
                alert('A server error has occured!')
            })
        })
    </script>
  </head>
  <body>

    <div id="main">
      <!-- include for the header and the menu -->
      <?php include 'header.php'; ?> 
      
      
      <div id="content">
	<div id="column2">
      <!-- <h1>Journal Articles</h1> -->
      <!-- <div id="articles"></div> -->
      <!-- <h1>Conference and Workshop Papers</h1> -->
      <div id="proceedings"></div>
	  <h1>Technical Reports</h1>
	  <ul style="line-height:1.4em">
	    <li>Apan Qasem and Ken Kennedy, 
              <em><a href="papers/tr05.pdf">Evaluating a Model for Cache Conflict Miss Prediction</a></em>, 
              Technical Report CS-TR05-457, Dept. of Computer Science, Rice University, Jul 2005.
	    </li>
	    <li>Apan Qasem, Guohua Jin and John Mellor-Crummey, 
              <em><a href="papers/tr03.pdf">Improving Performance with Integrated Program Transformations</a></em>, 
              Technical Report CS-TR03-419, Dept. of Computer Science, Rice University, Oct 2003.
	    </li>
	  </ul>
	  <h1>Theses</h1>
	  <ul style="line-height:1.4em">
	    <li>Hammad Rashid, 
	      <em>Parallel Knapsack Algorithms on Multicore
	      Architectures</em>,
	      Masters Thesis, (Advisor: Apan Qasem), Texas State University,
	      May 2010.</li>
	    <li>Joshua A. Magee, 
              <em>Automated Compiler Driven Superpage Allocation and its Applications</em>, 
              Masters Thesis, (Advisor: Apan Qasem), Texas State University, Dec 2008.
	    </li>
	    <li>Michael Jason Cade, 
              <em>Balancing Data Locality and Parallelism for Improved Application Performance on Multi-core Platforms</em>, 
              Masters Thesis, (Advisor: Apan Qasem), Texas State University, Dec 2008. 
	    </li>
	    <li>Apan Qasem, <em><a href="papers/diss.pdf">Automatic Tuning of Scientific Applications</a></em>, 
              Ph.D. Dissertation, Rice University, Jul 2007.
	    </li>
	    <li>Apan Qasem, 
              <em><a href="papers/thesis.pdf">Using a Swap Instruction to Reduce Memory Accesses in Applications</a></em>, 
              Masters Thesis, Florida State University, May 2001.</li> 
	  </ul>
	</div>
	
	<div id="column1">
	  <div class="sidebaritem">
	    <p><h1>Disclaimer</h1> <em>The material on this page is presented to ensure timely
	      dissemination of scholarly and technical work on a noncommercial
	      basis. Copyright and all rights therein are maintained by the
	      authors or by other copyright holders. It is understood that all
	      persons copying this information will adhere to the terms and
	      constraints invoked by each author's copyright. These works may
	      not be reposted without the explicit permission of the copyright
	      holder</em>.	     
	    </p>
	  </div>
	  <div class="sidebaritem">
	    <h1>Usage/Citation Stats</h1>
	      <p>DBLP <a href="http://www.informatik.uni-trier.de/~ley/db/indices/a-tree/q/Qasem:Apan.html">entry</a></p>
	      <p><a href="http://scholar.google.com/scholar?hl=en&q=apan+qasem&as_sdt=10000000000001&as_ylo=&as_vis=0">Google Scholar</a></p>
	      <p><a href="http://citeseerx.ist.psu.edu/search?q=apan+qasem&submit=Search&sort=rel">CiteseerX</a></p>
	      <p>Microsoft <a href="http://academic.research.microsoft.com/Author/1559441.aspx">Academic
	      Research</a></p>
	      <p><a href="http://academic.research.microsoft.com/Detail.aspx?entitytype=2&searchtype=1&id=1559441">Co-authors</a></p>
	      <p><a href="http://www.wikicfp.com/cfp/home">WikiCFP</a></p>
	  </div>
	  <div class="sidebaritem">
        <?php include 'sidebar_funding.php'; ?>
	  </div>  
	  <div class="sidebaritem">
	    <?php include 'sidebar_contact.php'; ?>
	  </div>
	</div>
      </div>
      <div id="footer">
	    <?php include 'footer.php' ?>
      </div>
    </div>
    <!-- Start of StatCounter Code for Default Guide -->
    <script type="text/javascript">
      var sc_project=10655733; 
      var sc_invisible=1; 
      var sc_security="14c1cf3b"; 
      var scJsHost = (("https:" == document.location.protocol) ? "https://secure." : "http://www.");
      document.write("<sc"+"ript type='text/javascript' src='" + scJsHost + "statcounter.com/counter/counter.js'></"+"script>");
    </script>
    <!-- End of StatCounter Code for Default Guide -->
  </body>
</html>
