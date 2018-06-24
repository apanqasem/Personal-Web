import {
  html,
  render
} from "https://unpkg.com/lit-html/lib/lit-extended.js?module";


class NavLinksComponent extends HTMLElement{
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
        <li class="nav__pill"><a href = "index.php"  class="nav__link">Home <i class="fas fa-chevron-right"></i>

</a></li>
        <li class="nav__pill"><a  href = "teaching.php"  class="nav__link">Teaching <i class="fas fa-chevron-right"></i>

</a></li>
        <li class="nav__pill"><a href = "reasearch.php" class="nav__link">Reasearch <i class="fas fa-chevron-right"></i>

</a></li>
        <li class="nav__pill"><a href = "publications.php"  class="nav__link" >Publications <i class="fas fa-chevron-right"></i>

</a></li>
        <li class="nav__pill"><a href = "about.php"  class="nav__link" >About <i class="fas fa-chevron-right"></i>

</a></li>
    `
  }
}
customElements.define("nav-links-component", NavLinksComponent); // define component
