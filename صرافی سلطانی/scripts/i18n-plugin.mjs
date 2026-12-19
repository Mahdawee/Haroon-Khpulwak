/**
 * افزونهٔ Vite برای ترجمهٔ خودکار متن‌های JSX
 * -----------------------------------------------------
 * متن‌های دری در JSX، ویژگی‌های UI و پیام‌های toast به‌صورت خودکار
 * با __t(...) بسته می‌شوند. بنابراین تمام صفحه‌ها سه‌زبانه می‌شوند
 * بدون آن که لازم باشد هر فایل دستی تغییر کند.
 */
import parserModule from "@babel/parser";
import traverseModule from "@babel/traverse";
import generateModule from "@babel/generator";
import * as t from "@babel/types";

const parser = parserModule.default || parserModule;
const traverse = traverseModule.default || traverseModule;
const generate = generateModule.default || generateModule;
const FA = /[\u0600-\u06FF]/;
const ATTRS = new Set(["title", "placeholder", "aria-label", "alt", "label", "desc", "text", "message", "sub", "hint"]);
const PROPS = new Set(["module", "kind", "label", "title", "desc", "text", "placeholder", "message", "sub", "hint", "unit", "crumb", "addTitle", "emptyTitle", "emptyDesc", "okText", "cancelText", "confirmText", "heading", "note", "caption", "t", "debitAccount", "creditAccount"]);

function keyOf(node) {
  if (node.type === "StringLiteral" && FA.test(node.value)) return node.value;
  if (node.type === "TemplateLiteral" && node.quasis.some((q) => FA.test(q.value.raw))) {
    let out = "";
    for (let i = 0; i < node.quasis.length; i++) {
      out += node.quasis[i].value.cooked ?? node.quasis[i].value.raw;
      if (i < node.expressions.length) out += `{{${i}}}`;
    }
    return out;
  }
  return null;
}

function call(key, expressions) {
  const args = [t.stringLiteral(key)];
  if (expressions && expressions.length) args.push(t.arrayExpression(expressions));
  return t.callExpression(t.identifier("__t"), args);
}

function transform(code, filename) {
  if (!filename.endsWith(".tsx") || filename.includes("/i18n/") || filename.includes("\\i18n\\")) return null;
  let ast;
  try {
    ast = parser.parse(code, { sourceType: "module", plugins: ["typescript", "jsx"], errorRecovery: true });
  } catch { return null; }
  let changed = false;

  const wrapExpression = (path, key, exprs) => {
    if (!key || !FA.test(key)) return false;
    const p = path;
    let q = p;
    while (q) {
      if (q.isCallExpression() && q.node.callee.type === "Identifier" && q.node.callee.name === "__t") return false;
      if (q.isImportDeclaration()) return false;
      q = q.parentPath;
    }
    p.replaceWith(call(key, exprs));
    changed = true;
    return true;
  };

  traverse(ast, {
    JSXText(path) {
      const text = path.node.value.trim();
      if (!text || !FA.test(text)) return;
      path.replaceWith(t.jsxExpressionContainer(call(text)));
      changed = true;
    },
    JSXAttribute(path) {
      const name = path.node.name?.name;
      if (typeof name !== "string" || !ATTRS.has(name)) return;
      const v = path.node.value;
      if (!v || v.type !== "StringLiteral") return;
      const key = keyOf(v);
      if (!key || !FA.test(key)) return;
      path.node.value = t.jsxExpressionContainer(call(key));
      changed = true;
    },
    JSXExpressionContainer(path) {
      const expr = path.node.expression;
      const key = keyOf(expr);
      if (!key || !FA.test(key)) return;
      const exprs = expr.type === "TemplateLiteral" ? expr.expressions : undefined;
      if (expr.type === "TemplateLiteral") {
        path.node.expression = call(key, exprs);
        changed = true;
      } else if (expr.type === "StringLiteral") {
        wrapExpression(path.get("expression"), key);
      }
    },
    StringLiteral(path) {
      const key = keyOf(path.node);
      if (!key || !FA.test(key)) return;
      const parent = path.parentPath;
      if (parent.isConditionalExpression() && (path.key === "consequent" || path.key === "alternate")) {
        wrapExpression(path, key);
      } else if (parent.isArrayExpression()) {
        wrapExpression(path, key);
      } else if (parent.isAssignmentPattern() && path.key === "right" &&
        (parent.parentPath.isObjectPattern() || parent.parentPath.isArrayPattern() || parent.parentPath.isFunction() || parent.parentPath.isObjectProperty())) {
        wrapExpression(path, key);
      }
    },
    ObjectProperty(path) {
      const k = path.node.key;
      const name = k.type === "Identifier" ? k.name : (k.type === "StringLiteral" ? k.value : "");
      if (!PROPS.has(name)) {
        // نگاشت‌های برچسب (مثل typeLabels) داخل تابع ساخته می‌شوند تا با تغییر زبان تازه بمانند.
        const fn = path.getFunctionParent();
        const fnName = fn?.node?.id?.name || "";
        if (!/label|title|config/i.test(fnName) || ["value", "id", "key", "type", "to", "table", "prefix"].includes(name)) return;
      }
      const v = path.node.value;
      const key = keyOf(v);
      if (!key || !FA.test(key)) return;
      if (v.type === "TemplateLiteral") {
        path.node.value = call(key, v.expressions);
        changed = true;
      } else {
        wrapExpression(path.get("value"), key);
      }
    },
    CallExpression(path) {
      const c = path.node.callee;
      let allowed = false;
      if (c.type === "MemberExpression" && c.object.type === "Identifier" && c.object.name === "toast") allowed = true;
      if (c.type === "Identifier" && ["confirm", "alert", "setError", "setProgress"].includes(c.name)) allowed = true;
      if (c.type === "Identifier" && /Field$|Label$|Button$|Option$|Tab$/.test(c.name)) {
        for (const arg of path.node.arguments) {
          const key = keyOf(arg);
          if (key && FA.test(key)) {
            if (arg.type === "TemplateLiteral") path.node.arguments[path.node.arguments.indexOf(arg)] = call(key, arg.expressions);
            else if (arg.type === "StringLiteral") path.get(`arguments.${path.node.arguments.indexOf(arg)}`).replaceWith(call(key));
            changed = true;
          }
        }
        return;
      }
      if (!allowed) return;
      const arg = path.node.arguments[0];
      if (!arg) return;
      const key = keyOf(arg);
      if (!key || !FA.test(key)) return;
      if (arg.type === "TemplateLiteral") {
        path.node.arguments[0] = call(key, arg.expressions);
        changed = true;
      } else {
        wrapExpression(path.get("arguments.0"), key);
      }
    },
  });

  if (!changed) return null;
  ast.program.body.unshift(
    t.importDeclaration(
      [t.importSpecifier(t.identifier("__t"), t.identifier("t"))],
      t.stringLiteral("@/i18n/runtime")
    )
  );
  const out = generate(ast, { sourceMaps: true, sourceFileName: filename, retainLines: false }, code);
  return { code: out.code, map: out.map };
}

export { transform as transformI18n };

export default function i18nPlugin() {
  return {
    name: "sarafi-i18n",
    enforce: "pre",
    transform(code, id) {
      const file = id.split("?")[0];
      if (!/\.tsx$/.test(file) || !file.includes("/src/")) return null;
      const res = transform(code, file);
      if (!res) return null;
      return { code: res.code, map: res.map };
    },
  };
}
