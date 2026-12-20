import { h } from "vue"
import { createIcon } from "../create-icon"

/** Selesai */
export const CompletedIcon = createIcon("CompletedIcon", () => [
  h("circle", { "cx": "12", "cy": "12", "r": "9", "stroke": "none", style: "fill:var(--ic-body, currentColor);fill-opacity:var(--ic-body-opacity, 0.15)" }),
  h("circle", { "cx": "12", "cy": "12", "r": "9", "fill": "none", "stroke-width": "2", "stroke-linecap": "round", "stroke-linejoin": "round", style: "stroke:var(--ic-line, currentColor);stroke-opacity:var(--ic-line-opacity, 1)" }),
  h("path", { "d": "M8 12.3l2.7 2.7 5.3-5.6", "fill": "none", "stroke-width": "2", "stroke-linecap": "round", "stroke-linejoin": "round", style: "stroke:var(--ic-line, currentColor);stroke-opacity:var(--ic-line-opacity, 1)" }),
])

export default CompletedIcon
