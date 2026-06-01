(function (blocks, element, blockEditor, components, i18n) {
  var el = element.createElement;
  var registerBlockType = blocks.registerBlockType;
  var useBlockProps = blockEditor.useBlockProps;
  var Placeholder = components.Placeholder;

  registerBlockType("techno/recruit-after-flow", {
    apiVersion: 3,
    title: i18n.__("入社後の流れ", "witc-tec"),
    description: i18n.__(
      "入社から配属・業務開始までのステップを表示します。",
      "witc-tec"
    ),
    keywords: [
      i18n.__("入社", "witc-tec"),
      i18n.__("流れ", "witc-tec"),
      i18n.__("研修", "witc-tec"),
      i18n.__("求人", "witc-tec"),
    ],
    icon: "list-view",
    category: "widgets",
    supports: {
      html: false,
      multiple: true,
    },
    edit: function () {
      var blockProps = useBlockProps({
        className:
          "techno-recruit-snippet-block-editor techno-recruit-after-flow-block-editor",
      });

      return el(
        "div",
        blockProps,
        el(Placeholder, {
          icon: "list-view",
          label: i18n.__("入社後の流れ", "witc-tec"),
          instructions: i18n.__(
            "公開ページでは、入社〜配属・業務開始までの流れが横並び（スマホは縦）で表示されます。ドラッグで並び替えできます。",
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
