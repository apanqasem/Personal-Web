import {
  html,
  render
} from "https://unpkg.com/lit-html/lib/lit-extended.js?module";


class HomeComponent extends HTMLElement{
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

       <div class="intro">
          <h1 class="title">Introduction</h1>
          <p>
            I am an Associate Professor in the <a href="http://www.cs.txstate.edu">Department of Computer
	    Science</a> and the Director of the <a href="http://compilers.cs.txstate.edu">Compilers Research
	    Lab (CRL)</a> at <a href="http://www.txstate.edu">Texas State University</a>.

          </p>
          <p>My research interests lie in the areas of automated performance tuning (autotuning), machine learning, GPGPU, energy efficiency and computer science education. My research has received support from the National Science Foundation (including
            a CAREER award), Department of Energy, Semiconductor Research Consortium (SRC), Nvidia, Intel and IBM (including a Faculty Award).
          </p>

          <p>I regularly teach the undergraduate and graduate compilers courses and serve as the coordinator of the CS I course.</p>

          <p>I joined Texas State in 2007 after finishing my Ph.D. at <a href="http://www.cs.rice.edu">Rice University</a>. My dissertation was supervised by <a href="http://www.nytimes.com/2007/02/09/obituaries/09kennedy.html?ex=1328677200&amp;en=e29dc54222308f46&amp;ei=5090&amp;partner=rssuserland&amp;emc=rss">Ken Kennedy</a>            and <a href="www.cs.rice.edu/~johnmc">John Mellor-Crummey</a>
          </p>

        </div>
        <div class="news">
          <h1 class="title">News</h1>
            <list-component componentSrc = "newsComponent.md"></list-component>
          <a href="/news" class="link">More...</a>
        </div>
    `
  }
}
customElements.define("home-component", HomeComponent); // define component
