import {
  html,
  render
} from "https://unpkg.com/lit-html/lib/lit-extended.js?module";


class ResearchComponent extends HTMLElement{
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
      <h1 class="title">Compilers Research Lab (CRL)</h1>
      <p> 
        The Compilers Research Lab (CRL) conducts research on a variety
        of problems in the area of high-performance computing. The main
        research goal of the group is to develop adaptive software
        technology that can increase programmer productivity, improve
        application performance and reduce power consumption on
        increasingly heterogeneous HPC architectures. Details on our
        current work can be found at the CRL <a href="http://compilers.cs.txstate.edu">website</a>. 
	  </p>
    <h4 class="title sub-title">Current Projects</h4>
    <list-component componentSrc = "currentCRLProjectsComponent.md"></list-component>
    <h4 class="title ">CS EDUCATION</h4>
    <p>My educational research activities strive to develop pedagogical tools and techniques that (i) enable easier integration of contemporary topics into the undergraduate computer science curriculum and (ii) make computer science concepts more accessible to non-majors.</p>
     <list-component componentSrc = "currentProjectsComponent.md"></list-component>



    `
  }
}
customElements.define("research-component", ResearchComponent); // define component
