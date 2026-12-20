import { h } from "vue"
import { createIcon } from "../create-icon"

/** Dikemas */
export const PackingIcon = createIcon("PackingIcon", () => [
  h("path", { "d": "M5 9h14v9a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2z", "stroke": "none", style: "fill:var(--ic-body, currentColor);fill-opacity:var(--ic-body-opacity, 0.15)" }),
  h("rect", { "x": "3", "y": "4", "width": "18", "height": "5", "rx": "1.5", "fill": "none", "stroke-width": "2", "stroke-linecap": "round", "stroke-linejoin": "round", style: "stroke:var(--ic-line, currentColor);stroke-opacity:var(--ic-line-opacity, 1)" }),
  h("path", { "d": "M5 9v9a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V9", "fill": "none", "stroke-width": "2", "stroke-linecap": "round", "stroke-linejoin": "round", style: "stroke:var(--ic-line, currentColor);stroke-opacity:var(--ic-line-opacity, 1)" }),
  h("path", { "d": "M10 13h4", "fill": "none", "stroke-width": "2", "stroke-linecap": "round", "stroke-linejoin": "round", style: "stroke:var(--ic-line, currentColor);stroke-opacity:var(--ic-line-opacity, 1)" }),
])

export default PackingIcon
