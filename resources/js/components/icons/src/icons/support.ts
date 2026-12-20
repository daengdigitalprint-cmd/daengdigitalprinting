import { h } from "vue"
import { createIcon } from "../create-icon"

/** Online Support */
export const SupportIcon = createIcon("SupportIcon", () => [
  h("rect", { "x": "4", "y": "13", "width": "4", "height": "6", "rx": "1.5", "stroke": "none", style: "fill:var(--ic-body, currentColor);fill-opacity:var(--ic-body-opacity, 0.15)" }),
  h("rect", { "x": "16", "y": "13", "width": "4", "height": "6", "rx": "1.5", "stroke": "none", style: "fill:var(--ic-body, currentColor);fill-opacity:var(--ic-body-opacity, 0.15)" }),
  h("path", { "d": "M4 13v-1a8 8 0 0 1 16 0v1", "fill": "none", "stroke-width": "2", "stroke-linecap": "round", "stroke-linejoin": "round", style: "stroke:var(--ic-line, currentColor);stroke-opacity:var(--ic-line-opacity, 1)" }),
  h("rect", { "x": "4", "y": "13", "width": "4", "height": "6", "rx": "1.5", "fill": "none", "stroke-width": "2", "stroke-linecap": "round", "stroke-linejoin": "round", style: "stroke:var(--ic-line, currentColor);stroke-opacity:var(--ic-line-opacity, 1)" }),
  h("rect", { "x": "16", "y": "13", "width": "4", "height": "6", "rx": "1.5", "fill": "none", "stroke-width": "2", "stroke-linecap": "round", "stroke-linejoin": "round", style: "stroke:var(--ic-line, currentColor);stroke-opacity:var(--ic-line-opacity, 1)" }),
  h("path", { "d": "M18 19v.5a1.5 1.5 0 0 1-1.5 1.5H13.5", "fill": "none", "stroke-width": "2", "stroke-linecap": "round", "stroke-linejoin": "round", style: "stroke:var(--ic-line, currentColor);stroke-opacity:var(--ic-line-opacity, 1)" }),
])

export default SupportIcon
