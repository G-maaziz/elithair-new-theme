const fs = require("fs-extra");
const path = require("path");

const blockName = process.argv[2];

if (!blockName) {
  console.log("Provide block name");
  process.exit();
}

const sectionPath = `src/sections/${blockName}`;
const blockPath = `blocks/${blockName}`;

fs.ensureDirSync(blockPath);

const schema = require(`../${sectionPath}/schema.json`);

const blockJson = {
  name: `acf/${schema.name}`,
  title: schema.title,
  category: "custom",
  icon: "layout",
  acf: {
    mode: "preview",
    renderTemplate: "template.php"
  }
};

fs.writeJsonSync(`${blockPath}/block.json`, blockJson, { spaces: 2 });

const template = fs.readFileSync(`${sectionPath}/hero.html`, "utf8");

const phpTemplate = template.replace(/{{(.*?)}}/g, "<?php the_field('$1'); ?>");

fs.writeFileSync(`${blockPath}/template.php`, phpTemplate);

console.log("Block generated:", blockName);