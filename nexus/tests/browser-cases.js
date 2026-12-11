/* Runs in an isolated npm run demo workspace created for this test. */
(async () => {
  const report=window.nexusTest={passed:[],done:false,error:null};
  const delay=ms=>new Promise(r=>setTimeout(r,ms));
  function visible(el){return el&&el.getClientRects().length>0;}
  async function wait(check,label) {
    const end=Date.now()+10000;
    while(Date.now()<end){const v=check();if(v)return v;await delay(30);}
    throw Error('Timed out: '+label+' | '+(document.querySelector('[role=alert]')?.innerText??'')+' | '+document.querySelector('h1')?.innerText);
  }
  const all=sel=>[...document.querySelectorAll(sel)];
  const button=(label,root=document)=>[...root.querySelectorAll('button')].find(e=>visible(e)&&e.innerText.trim()===label&&!e.disabled);
  const text=s=>document.body.innerText.includes(s);
  const check=(n,v)=>{if(!v)throw Error(n);report.passed.push(n);};
  async function click(label,root=document){const b=await wait(()=>button(label,root),'button '+label);b.click();await delay(70);}
  async function open(path){location.hash='/'+path;await delay(80);}
  async function labelField(label,root=document) {
    return wait(()=>[...root.querySelectorAll('label')].find(e=>visible(e)&&e.innerText.trim().startsWith(label))?.querySelector('input,select,textarea'),'field '+label);
  }
  async function fill(label,val,root=document){
    const e=await labelField(label,root);e.focus();e.value=val;e.dispatchEvent(new Event(e.tagName==='SELECT'?'change':'input',{bubbles:true}));e.blur();
  }
  async function role(profile){
    const e=document.querySelector('.sample-select select');e.value=profile;e.dispatchEvent(new Event('change',{bubbles:true}));
    await wait(()=>document.querySelector('h1')?.innerText==='Network overview' && document.querySelector('.sample-select select')?.value===profile && !document.querySelector('.sample-select select')?.disabled,'switch '+profile);
  }
  async function current(title,tab){
    await open('requests');const a=await wait(()=>all('td a').find(e=>e.innerText.trim()===title),'RFQ '+title);a.click();
    await wait(()=>document.querySelector('h1')?.innerText===title,'RFQ details');if(tab)await click(tab);
  }
  try{
    await wait(()=>text('Network overview')&&text('Western region crate allocation'),'initial workspace');
    check('branded merchant dashboard',document.querySelector('.top-logo img').alt==='Silky Systems');
    await current('Western region crate allocation','Decision');
    check('split recommendation displays both suppliers',text('Najd Packaging')&&text('Gulf Materials')&&document.querySelectorAll('.plan-line').length===2);
    await click('Approve allocation');await click('Confirm award');
    await wait(()=>document.querySelectorAll('.offer-list .offer').length===2 && text('Fulfillment orders'),'two order allocations');
    check('two committed purchase orders',true);
    await role('vendor');await click('Publish capacity');
    await fill('Product name','Reusable QA tray');await fill('Canonical SKU','TRAY-QA');await fill('On hand','50');await fill('Delivered unit rate','12.50');await fill('Lead time','1');
    await click('Save capacity');await wait(()=>text('Reusable QA tray')&&document.querySelector('.cap-grid'),'published capability');
    check('vendor publishes available stock',true);
    await role('merchant');await click('Create RFQ');await fill('Buying instruction','3 units TRAY-QA to Riyadh in 4 days, budget SAR 60');await click('Fill draft');
    await wait(asyncPlaceholder,'draft extraction');
    function asyncPlaceholder(){return [...document.querySelectorAll('input')].some(e=>e.value==='60');}
    check('natural language produces real form values',(await labelField('Quantity')).value==='3');
    await fill('Request title','QA tray purchase');await fill('Baseline unit cost','15');await click('Publish RFQ');
    await wait(()=>document.querySelector('h1')?.innerText==='QA tray purchase','new RFQ');
    await role('vendor');await current('QA tray purchase','Negotiation');await click('Submit firm offer');
    await fill('Delivered unit price','12.50',document.querySelector('.dialog'));await click('Confirm',document.querySelector('.dialog'));
    await wait(()=>text('Firm offer')&&!document.querySelector('.dialog'),'firm offer');
    check('vendor submits private firm terms',true);
    await role('merchant');await current('QA tray purchase','Negotiation');await click('Counteroffer');await fill('Delivered unit price','12',document.querySelector('.dialog'));await click('Confirm',document.querySelector('.dialog'));
    await wait(()=>!document.querySelector('.dialog')&&document.querySelector('.offer .pill')?.innerText==='Counteroffer','counter');
    await role('vendor');await current('QA tray purchase','Negotiation');await click('Submit firm offer');await click('Confirm',document.querySelector('.dialog'));
    await wait(()=>!document.querySelector('.dialog')&&document.querySelector('.offer .pill')?.innerText==='Firm offer','revised quote');
    check('buyer and vendor exchange counteroffers',true);
    await role('merchant');await current('QA tray purchase','Decision');await click('Approve allocation');await click('Confirm award');
    await wait(()=>text('Fulfillment orders')&&document.querySelector('.offer-list .offer'),'award');
    await role('vendor');await current('QA tray purchase','Fulfillment');await click('Record dispatch');await fill('Quantity','2',document.querySelector('.dialog'));await fill('Evidence reference','QA-DISPATCH',document.querySelector('.dialog'));await click('Confirm',document.querySelector('.dialog'));await wait(()=>!document.querySelector('.dialog'),'dispatch');
    await role('merchant');await current('QA tray purchase','Fulfillment');await click('Confirm receipt');await fill('Evidence reference','QA-RECEIPT',document.querySelector('.dialog'));await click('Confirm',document.querySelector('.dialog'));await wait(()=>!document.querySelector('.dialog'),'receipt');
    await click('Release unshipped quantity');await fill('Exception reference','QA-SHORT',document.querySelector('.dialog'));await click('Confirm',document.querySelector('.dialog'));
    await wait(()=>!document.querySelector('.dialog')&&text('Closed short'),'short close');check('partial fulfillment and shortage reconciliation',true);
    await click('Decision');check('savings use received units only',document.querySelector('.inside').innerText.replace(/\s/g,'').includes('SAR6'));
    await click('Proof');check('downloadable verified decision trace',!!button('Export proof')&&text('Chain verified'));
    await click('العربية');await wait(()=>document.documentElement.dir==='rtl','RTL direction');check('Arabic proof and RTL',text('الإثبات الاقتصادي'));
    await click('English');await open('intelligence');await wait(()=>text('Demand outlook'),'intelligence');
    check('insufficient history is reported',text('Awaiting history'));
    await open('overview');await wait(()=>text('Recent exchanges'),'return to overview');
  }catch(e){report.error=String(e.stack||e);}
  report.done=true;
})();

