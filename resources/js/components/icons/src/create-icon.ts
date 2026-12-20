import { defineComponent, h, useId, type PropType, type VNode } from "vue"

export function createIcon(name: string, render: (id: string) => VNode[]) {
  return defineComponent({
    name,
    props: {
      /** Width and height. Default 24. */
      size: { type: [Number, String] as PropType<number | string>, default: 24 },
      /** Accessible name. Without it (or aria-label) the icon is decorative. */
      title: { type: String, default: undefined },
    },
    setup(props, { attrs }) {
      const id = "gi" + String(useId()).replace(/[^a-zA-Z0-9_-]/g, "")
      return () => {
        const labelled = Boolean(props.title || attrs["aria-label"] || attrs["aria-labelledby"])
        return h(
          "svg",
          {
            xmlns: "http://www.w3.org/2000/svg",
            width: props.size,
            height: props.size,
            viewBox: "0 0 24 24", "shape-rendering": "geometricPrecision",
            focusable: "false",
            role: labelled ? "img" : undefined,
            "aria-hidden": labelled ? undefined : "true",
            "aria-labelledby": props.title && !attrs["aria-label"] ? `${id}-title` : undefined,
          },
          [props.title ? h("title", { id: `${id}-title` }, props.title) : null, ...render(id)],
        )
      }
    },
  })
}
