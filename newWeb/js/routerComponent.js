import {
  html,
  render
} from "https://unpkg.com/lit-html/lib/lit-extended.js?module";


class RouterComponent extends HTMLElement{

  constructor(){
    super();
    this.root = this.attachShadow({ mode: "open" });
    render(this.render(location.pathname), this.root);
    document.getElementById("home").addEventListener("click", this.route.bind(this));
    document.getElementById("teaching").addEventListener("click", this.route.bind(this));
    document.getElementById("reasearch").addEventListener("click", this.route.bind(this));
    document.getElementById("publications").addEventListener("click", this.route.bind(this));
    document.getElementById("about").addEventListener("click", this.route.bind(this));
    window.addEventListener('popstate', event => {
      //if user clicks back button and forward button to go back a page
        render(this.render(location.pathname), this.root);
    }, false);

    window.onbeforeunload = function(e) {

    };
  }


  route($e){
    $e.preventDefault();
    let page = $e.target.id;
    if(page === "home"){
      history.pushState(null, '', `/`);
    }else{
      history.pushState(null, '', `/${page}.html`);
    }

    //location.assign(`/${page}`);
    console.log(location.pathname);

    render(this.render(location.pathname), this.root);
  }
   render(page){
        switch(page){
          case "/index.html":
              return html `<home-component></home-component>`;
              break;
          case "/teaching.html":
              return html `<teaching-component></teaching-component>`

              break;
          case "/reasearch.html":
              return html `<research-component></research-component>`
              break;
          case "/publications.html":
                return html `<publications-component></publications-component>`
              break;
          case "/about.html":
                return html `<about-component></about-component>`
              break;
          default:
               return html `<home-component></home-component>`;
              // return html `<p class = "error">Route does not exist please check that it has been added to routerComponent.js</p>`;
        }
   }
}

customElements.define("router-component",RouterComponent);
