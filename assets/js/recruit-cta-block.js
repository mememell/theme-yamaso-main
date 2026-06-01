(function (blocks, element, blockEditor, components, i18n) {
  var el = element.createElement;
  var registerBlockType = blocks.registerBlockType;
  var useBlockProps = blockEditor.useBlockProps;
  var Placeholder = components.Placeholder;

  registerBlockType("techno/recruit-cta", {
    apiVersion: 3,
    title: i18n.__("求人CTA（相談・応募）", "witc-tec"),
    description: i18n.__(
      "「相談する」「応募する」ボタンエリアを表示します。",
      "witc-tec"
    ),
    keywords: [
      i18n.__("CTA", "witc-tec"),
      i18n.__("応募", "witc-tec"),
      i18n.__("相談", "witc-tec"),
      i18n.__("求人", "witc-tec"),
    ],
    icon: "megaphone",
    category: "widgets",
    supports: {
      html: false,
      multiple: true,
    },
    edit: function () {
      var blockProps = useBlockProps({
        className: "techno-recruit-snippet-block-editor techno-recruit-cta-block-editor",
      });

      return el(
        "div",
        blockProps,
        el(Placeholder, {
          icon: "megaphone",
          label: i18n.__("求人CTA（相談・応募）", "witc-tec"),
          instructions: i18n.__(
            "公開ページでは、背景付きのCTAエリアに「相談する」「応募する」の2ボタンが表示されます。ドラッグで並び替えできます。",
            "witc-tec"
          ),
        })
      );
    },
    save: function () {
      return null;
    },
  });
})(window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.i18n);
