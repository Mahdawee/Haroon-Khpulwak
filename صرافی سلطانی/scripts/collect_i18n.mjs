import fs from 'node:fs';
import path from 'node:path';
import { globSync } from 'node:fs';
import parserModule from '@babel/parser';
import traverseModule from '@babel/traverse';
const parser = parserModule.default || parserModule;
const traverse = traverseModule.default || traverseModule;
const fa=/[\u0600-\u06FF]/;
const ATTRS=new Set(['title','placeholder','aria-label','alt','label','desc','text','message','sub','hint']);
const PROPS=new Set(['label','title','desc','text','placeholder','message','sub','hint','unit']);
const files=globSync('src/**/*.tsx');
const keys=new Set(); const hits=[];
function keyOf(node){
  if(node.type==='StringLiteral' && fa.test(node.value)) return node.value;
  if(node.type==='TemplateLiteral' && node.quasis.some(q=>fa.test(q.value.raw))){
    return node.quasis.map((q,i)=>q.value.raw+(i<node.expressions.length?'{{'+i+'}}':'')).join('');
  }
  return null;
}
for(const f of files){
 const code=fs.readFileSync(f,'utf8');
 let ast;
 try{ast=parser.parse(code,{sourceType:'module',plugins:['typescript','jsx']});}catch(e){console.error('parse',f,e.message);continue;}
 traverse(ast,{
  JSXText(p){const t=p.node.value.trim(); if(fa.test(t)){keys.add(t);hits.push([f,'jsx',t]);}},
  JSXAttribute(p){const n=p.node.name.name; if(typeof n!=='string'||!ATTRS.has(n))return; const v=p.node.value; if(v?.type==='StringLiteral'){const k=keyOf(v); if(k){keys.add(k);hits.push([f,'attr:'+n,k]);}}},
  ObjectProperty(p){const k=p.node.key; const name=k.type==='Identifier'?k.name:(k.type==='StringLiteral'?k.value:''); if(!PROPS.has(name))return; const v=p.node.value; const key=keyOf(v); if(key){keys.add(key);hits.push([f,'prop:'+name,key]);}},
  CallExpression(p){let name=''; const c=p.node.callee; if(c.type==='MemberExpression'){const o=c.object.type==='Identifier'?c.object.name:''; const prop=c.property.type==='Identifier'?c.property.name:''; if(o==='toast') name='toast.'+prop; else if(prop==='push'&&o==='history') name='history.push';} else if(c.type==='Identifier'){if(['confirm','alert','setError'].includes(c.name))name=c.name;}
   if(!name)return; const arg=p.node.arguments[0]; if(!arg)return; const key=keyOf(arg); if(key){keys.add(key);hits.push([f,'call:'+name,key]);}
  },
  StringLiteral(p){ // direct JSX expression child
   if(!fa.test(p.node.value))return;
   let q=p.parentPath; let ok=false;
   while(q){ if(q.isJSXExpressionContainer()){ok=true;break;} if(q.isJSXAttribute())break; if(q.isCallExpression()||q.isObjectProperty()||q.isJSXText())break; q=q.parentPath; }
   if(ok){keys.add(p.node.value);hits.push([f,'jsx-expr',p.node.value]);}
  },
  TemplateLiteral(p){
   if(!p.node.quasis.some(q=>fa.test(q.value.raw)))return;
   let q=p.parentPath; let ok=false;
   while(q){ if(q.isJSXExpressionContainer()||q.isJSXAttribute()){ok=true;break;} if(q.isCallExpression()||q.isObjectProperty()||q.isJSXText())break; q=q.parentPath; }
   if(ok){const k=keyOf(p.node); if(k){keys.add(k);hits.push([f,'jsx-template',k]);}}
  }
 });
}
fs.writeFileSync('/tmp/i18n_keys.json',JSON.stringify([...keys].sort(),null,0));
fs.writeFileSync('/tmp/i18n_hits.json',JSON.stringify(hits,null,0));
console.log('keys',keys.size,'hits',hits.length);
