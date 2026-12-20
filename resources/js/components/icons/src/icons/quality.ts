import { h } from "vue"
import { createIcon } from "../create-icon"

/** Berkualitas */
export const QualityIcon = createIcon("QualityIcon", () => [
  h("circle", { "cx": "12", "cy": "9.5", "r": "5.5", "stroke": "none", style: "fill:var(--ic-body, currentColor);fill-opacity:var(--ic-body-opacity, 0.15)" }),
  h("path", { "d": "M8.6 13.8L7.5 21l4.5-2.5 4.5 2.5-1.1-7.2", "fill": "none", "stroke-width": "2", "stroke-linecap": "round", "stroke-linejoin": "round", style: "stroke:var(--ic-line, currentColor);stroke-opacity:var(--ic-line-opacity, 1)" }),
  h("circle", { "cx": "12", "cy": "9.5", "r": "5.5", "fill": "none", "stroke-width": "2", "stroke-linecap": "round", "stroke-linejoin": "round", style: "stroke:var(--ic-line, currentColor);stroke-opacity:var(--ic-line-opacity, 1)" }),
  h("path", { "d": "M9.8 9.6l1.5 1.5 2.9-3", "fill": "none", "stroke-width": "2", "stroke-linecap": "round", "stroke-linejoin": "round", style: "stroke:var(--ic-line, currentColor);stroke-opacity:var(--ic-line-opacity, 1)" }),
])

export default QualityIcon
