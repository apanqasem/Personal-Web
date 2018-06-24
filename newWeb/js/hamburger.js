var open = document.querySelector('.open');
var close = document.querySelector('.close');
var mobileMenu = document.querySelector('.nav');
var grid = document.querySelector('.grid');
var topButton = document.querySelector('.top-button');
var body =  document.querySelector('body');
var html =  document.querySelector('html');
open.addEventListener("click", animate);
close.addEventListener("click", animate);


function animate($e){
  if (open.classList.contains('clicked')) {
    //if the menu is already opend and the user clicks
    //add the rewind animation to revert back to hamburger
      open.classList.remove("clicked");
      close.classList.remove("clicked");
      open.classList.add("clicked-rewind");
      close.classList.add("clicked-rewind");
      mobileMenu.classList.remove("open"); 
      topButton.classList.remove("open");
      grid.classList.remove("open");
      body.classList.remove("open"); 
      html.classList.remove("open"); 

      
  }
  else{
    //if the menu is clicked and not already open show click animation
    open.classList.add("clicked");
    close.classList.add("clicked");
    open.classList.remove("clicked-rewind");
    close.classList.remove("clicked-rewind");
    mobileMenu.classList.add("open");
    topButton.classList.add("open");
    grid.classList.add("open");
    body.classList.add("open"); 
    html.classList.add("open"); 

  }
}

window.onclick = function(event) {
  //if clicked out side the modal on the over lay then close menu
    if (event.target == body) {
        if (open.classList.contains('clicked')){animate();}
      else if(filters.classList.contains('open')){toggleFilters();}
        
    }
}