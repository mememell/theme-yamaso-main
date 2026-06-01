(function (blocks, element, blockEditor, components, i18n) {
  var el = element.createElement;
  var registerBlockType = blocks.registerBlockType;
  var useBlockProps = blockEditor.useBlockProps;
  var Placeholder = components.Placeholder;

  registerBlockType("techno/recruit-application-flow", {
    apiVersion: 3,
    title: i18n.__("応募までの流れ", "witc-tec"),
    description: i18n.__(
      "応募から内定までの4ステップをカード形式で表示します。",
      "witc-tec"
    ),
    keywords: [
      i18n.__("応募", "witc-tec"),
      i18n.__("面接", "witc-tec"),
      i18n.__("流れ", "witc-tec"),
      i18n.__("求人", "witc-tec"),
    ],
    icon: "forms",
    category: "widgets",
    supports: {
      html: false,
      multiple: true,
    },
    edit: function () {
      var blockProps = useBlockProps({
        className:
          "techno-recruit-snippet-block-editor techno-recruit-application-flow-block-editor",
      });

      return el(
        "div",
        blockProps,
        el(Placeholder, {
          icon: "forms",
          label: i18n.__("応募までの流れ", "witc-tec"),
          instructions: i18n.__(
            "公開ページでは、応募・面接予約・Web面接・内定の4カードとWeb応募ボタンが表示されます。ドラッグで並び替えできます。",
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
