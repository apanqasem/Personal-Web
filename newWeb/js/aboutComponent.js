import {
  html,
  render
} from "https://unpkg.com/lit-html/lib/lit-extended.js?module";


class AboutComponent extends HTMLElement{
   constructor(){
     super();
     this.root = this.attachShadow({ mode: "open" });
     render(this.render(), this.root);
   }


render(){
  return html `
      <link rel="stylesheet" href="css/normalize.css">
      <link rel="stylesheet" href="css/main.css">
      <link rel="stylesheet" href="css/styles.processed.css">
      <h1 class="title">CV</h1>
      <ul style="padding-left:20px">
        <li><a href="cv/qasem_cv.pdf">PDF</a></li>
      </ul>
      <h1 class="title">Quick Facts</h1>
      <ul class = "list" style="padding-left:20px">
        <li class = "list__item">My <a href="genealogy.php">academic genealogy</a> can be traced back to Chebyshev and Markov</li>
        <li class = "list__item">My <a href="http://www.oakland.edu/enp/">Erdos</a> numbers is <a href="erdos.php">3</a></li> 
      </ul>
    `
  }
}
customElements.define("about-component", AboutComponent); // define component
