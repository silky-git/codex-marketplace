const entities={amp:'&',gt:'>',lt:'<',quot:'"',apos:"'",nbsp:'\u00a0'};
function decode(html) {
  return html.replace(/&(#x[0-9a-f]+|#[0-9]+|[a-z]+);/gi,(raw,name)=>{
    if(name.startsWith('#x'))return String.fromCodePoint(parseInt(name.slice(2),16));
    if(name.startsWith('#'))return String.fromCodePoint(Number(name.slice(1)));
    if(!(name in entities))throw Error('Use a Unicode literal for HTML entity '+raw);
    return entities[name];
  });
}
// The vendored browser compiler uses a div solely to decode entities in trusted
// templates. Implement that single compilation-time DOM operation offline.
export const compilerDocument={createElement:()=>({
  set innerHTML(markup) {
    const attribute=markup.match(/^<div foo="([\s\S]*)">$/);
    this.textContent=decode(markup);
    this.children=attribute?[{getAttribute:()=>decode(attribute[1])}]:[];
  }
})};

