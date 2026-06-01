(function (blocks, element, blockEditor, components, i18n) {
  var el = element.createElement;
  var registerBlockType = blocks.registerBlockType;
  var RichText = blockEditor.RichText;
  var InspectorControls = blockEditor.InspectorControls;
  var URLInput = blockEditor.URLInput;
  var PanelBody = components.PanelBody;
  var ToggleControl = components.ToggleControl;

  registerBlockType("techno/column-button", {
    title: i18n.__("コラムボタン", "witc-tec"),
    icon: "button",
    category: "widgets",
    attributes: {
      text: {
        type: "string",
        default: "",
      },
      url: {
        type: "string",
        default: "",
      },
      openInNewTab: {
        type: "boolean",
        default: false,
      },
    },
    edit: function (props) {
      var attributes = props.attributes;

      return el(
        "div",
        { className: "single-column__editor-button-block" },
        el(
          InspectorControls,
          {},
          el(
            PanelBody,
            { title: i18n.__("リンク設定", "witc-tec"), initialOpen: true },
            el(URLInput, {
              value: attributes.url,
              onChange: function (newUrl) {
                props.setAttributes({ url: newUrl || "" });
              },
            }),
            el(ToggleControl, {
              label: i18n.__("新しいタブで開く", "witc-tec"),
              checked: !!attributes.openInNewTab,
              onChange: function (value) {
                props.setAttributes({ openInNewTab: !!value });
              },
            })
          )
        ),
        el(
          "div",
          { className: "components-placeholder" },
          el("strong", {}, i18n.__("コラムボタン", "witc-tec")),
          el(RichText, {
            tagName: "p",
            value: attributes.text,
            placeholder: i18n.__("ボタン文言を入力", "witc-tec"),
            onChange: function (newText) {
              props.setAttributes({ text: newText || "" });
            },
          }),
          el("p", {}, attributes.url ? attributes.url : i18n.__("リンク未設定", "witc-tec"))
        )
      );
    },
    save: function () {
      return null;
    },
  });
})(window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.i18n);
