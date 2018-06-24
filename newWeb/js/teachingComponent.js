import {
  html,
  render
} from "https://unpkg.com/lit-html/lib/lit-extended.js?module";


class TeachingComponent extends HTMLElement{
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
      <h1 class="title">TEACHING SCHEDULE</h1>
      <list-component componentSrc = "teachingScheduleComponent.md"></list-component>
      <h1 class="title">PREVIOUSLY TAUGHT AT TX STATE</h1>
      <list-component componentSrc = "perviousTaughtTxStateComponent.md"></list-component>
      <h1 class="title">PREVIOUSLY TAUGHT AT OTHER INSTITUTIONS</h1>
      <list-component componentSrc = "perviousTaughtElsewhereComponent.md"></list-component>
    `
  }
}
customElements.define("teaching-component", TeachingComponent); // define component
