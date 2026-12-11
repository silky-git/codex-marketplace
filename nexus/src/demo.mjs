import { registerOrg,addUser,one,run,offsetDate,transaction,all } from './core.mjs';
import { publish,openDemand,approve,detail,move,negotiate } from './exchange.mjs';

export function seedDemo(db) {
  return transaction(db,()=>{
    const org=(name,ar,role,city,tag)=>{
      const org_id=registerOrg(db,name,role,city,ar,tag);
      const user_id=addUser(db,org_id,tag+'@example.test',name);
      return {org_id,user_id,role};
    };
    const buyer=org('Madar Distribution','مدار للتوزيع','merchant','Riyadh','madar');
    const n=org('Najd Packaging','نجد للتعبئة','vendor','Riyadh','najd');
    const g=org('Gulf Materials','مواد الخليج','vendor','Dammam','gulf');
    const h=org('Hijaz Works','مصانع الحجاز','vendor','Jeddah','hijaz');
    const stock=(a,sku,label,label_ar,on_hand,price,lead_days,city,kind='stock',unit='ea',auto_quote=true)=>publish(db,a,{sku,label,label_ar,unit,on_hand,price,minimum:1,lead_days,city,kind,auto_quote,auto_floor:a===n?Math.floor(price*0.92):null,fresh_until:offsetDate(21)});
    stock(n,'CRATE-60','60 L stackable crate','صندوق قابل للتكديس ٦٠ لتر',620,1850,2,'Riyadh');
    stock(g,'CRATE-60','60 L stackable crate','صندوق قابل للتكديس ٦٠ لتر',1100,2090,3,'Dammam');
    stock(h,'CRATE-60','60 L stackable crate','صندوق قابل للتكديس ٦٠ لتر',2000,2275,4,'Jeddah','production');
    stock(n,'FILM-23','23 μm stretch film','غشاء تغليف ٢٣ ميكرون',950,690,1,'Riyadh','stock','kg');
    stock(g,'PALLET-12','Industrial pallet','منصة تحميل صناعية',420,4400,2,'Dammam');
    stock(h,'PACK-HR','Contract packing','خدمة التعبئة التعاقدية',72,7950,1,'Jeddah','service','hr',false);
    const request=(title,sku,unit,qty,budget,baseline,destination,max_vendors=2)=>openDemand(db,buyer,{title,sku,unit,qty,budget,baseline,destination,max_vendors,need_by:offsetDate(8)});
    const closed=request('Pallet replenishment','PALLET-12','ea',80,420000,5100,'Riyadh');
    const order=approve(db,buyer,closed.id,{fingerprint:detail(db,buyer,closed.id).decision.fingerprint}).orders[0];
    move(db,g,order,{qty:80,ref:'DEMO-POD-138'},'dispatch');
    move(db,buyer,order,{qty:80,ref:'DEMO-GRN-138'},'receive');
    const transit=request('Stretch film replenishment','FILM-23','kg',250,195000,800,'Jeddah');
    const shipment=approve(db,buyer,transit.id,{fingerprint:detail(db,buyer,transit.id).decision.fingerprint}).orders[0];
    move(db,n,shipment,{qty:120,ref:'DEMO-DSP-402'},'dispatch');
    request('Western region crate allocation','CRATE-60','ea',900,2000000,2450,'Jeddah');
    request('Packing shift coverage','PACK-HR','hr',32,288000,9000,'Jeddah',1);
    return {merchant:buyer.org_id,vendor:n.org_id};
  });
}

