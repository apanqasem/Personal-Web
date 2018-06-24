import {
  html,
  render
} from "https://unpkg.com/lit-html/lib/lit-extended.js?module";
//Note I evenvtually should create a config file that allows user to configure different component links
//ex : repoConfig{
//        repo: apanTest //name of the repo
//     }
//ex : componentConfig{
//        news: newsComponent.md //this would be the name of the file located in the repo
//     }
class ListComponent extends HTMLElement {
  constructor() {
    super();
    this.root = this.attachShadow({ mode: "open" });
    render(this.render(), this.root);
    this.getList();
  }

  get componentSrc(){
    return this.getAttribute('componentSrc');
  }

  htmlToElement(html) {
    var template = document.createElement("template");
    html = html.trim(); // Never return a text node of whitespace as the result
    template.innerHTML = html;
    return template.content.firstChild;
  }
  htmlToElements(html) {
    var template = document.createElement("template");
    html = html.trim(); // Never return a text node of whitespace as the result
    template.innerHTML = html;
    return template.content.childNodes;
  }



  getList() {
    let that = this; // save scope so it exsist later on
    // return fetch(
    //  `https://api.github.com/repos/Spaceage1217/apanTest/contents/${this.componentSrc}`
    // )
    //   .then(res => {
    //     console.log('why dont you work',res);
    //     return res.json();
    //   })
    //   .then(myJson => {
    //     let md = atob(myJson.content); //decode the base 64 content with atob then render it
    //     render(this.render(md), this.root);
    //   }).catch((err)=>{
    //     let md = `<div class = "error" >${this.componentSrc} not found in list component. Please make sure the that the github repo file name matches the name set for the componentSrc  this includes '.' extensions for example 'myComponent.md' for markdown files</div>`
    //     render(this.render(md), this.root);
    // });
        /* ajax requests to get html and appending the received html */
    let component = $.ajax(`markdownComponents/${this.componentSrc}`);
    component.done(function(data) {
      render(that.render(data), that.root);
    })
    component.fail(function() {
      let data = `<div class = "error" >${that.componentSrc} not found in list component. Please make sure the that the github repo file name matches the name set for the componentSrc  this includes '.' extensions for example 'myComponent.md' for markdown files</div>`
      render(that.render(data), that.root);    })

}

  render(md="# loading....") {
    showdown.setOption("noHeaderId", "true");
    let converter = new showdown.Converter();
    md = md.replace(/^(?=\n)$|^\s*|\s*$|\n\n+/gm,"");  //remove empty new lines if any
    let mdArray = md.split("\n");
    let tags = mdArray.map(item => {
      let regex = new RegExp(/(.+?)(?=:)/);
      if(!this.componentSrc.includes("ProjectsComponent")){
        item = item.replace(regex, "<b>$1</b>");
      }
       //add bold tag around dates signified by a colon right after for example  "may'20:"
      let mdToHtml = converter.makeHtml(item); // convert to html
      let res = this.htmlToElement(mdToHtml); //take html string turn into element
      return res;
    });
    return html
       `
         <link rel="stylesheet" href="css/main.css">
         <link rel="stylesheet" href="css/styles.processed.css">
      <ul class = "list">
        ${tags.map(tag => {
          if(this.componentSrc.includes("ProjectsComponent")){
            return html`<li class = "no-link-highlight list__item">${tag}</li>`;
          }
           return html`<li class = "list__item">${tag}</li>`;

        })}
      </ul>
     `;
  }
}

customElements.define("list-component", ListComponent); // define component
