import { h } from "vue"
import { createIcon } from "../create-icon"

/** Dikirim */
export const ShippingIcon = createIcon("ShippingIcon", () => [
  h("rect", { "x": "3", "y": "6", "width": "11", "height": "9.5", "rx": "1.5", "stroke": "none", style: "fill:var(--ic-body, currentColor);fill-opacity:var(--ic-body-opacity, 0.15)" }),
  h("rect", { "x": "3", "y": "6", "width": "11", "height": "9.5", "rx": "1.5", "fill": "none", "stroke-width": "2", "stroke-linecap": "round", "stroke-linejoin": "round", style: "stroke:var(--ic-line, currentColor);stroke-opacity:var(--ic-line-opacity, 1)" }),
  h("path", { "d": "M14 9.5h3.3a1 1 0 0 1 .8.4l2.7 3.4a1 1 0 0 1 .2.6v1.6H14", "fill": "none", "stroke-width": "2", "stroke-linecap": "round", "stroke-linejoin": "round", style: "stroke:var(--ic-line, currentColor);stroke-opacity:var(--ic-line-opacity, 1)" }),
  h("circle", { "cx": "7.5", "cy": "18", "r": "1.75", "fill": "none", "stroke-width": "2", "stroke-linecap": "round", "stroke-linejoin": "round", style: "stroke:var(--ic-line, currentColor);stroke-opacity:var(--ic-line-opacity, 1)" }),
  h("circle", { "cx": "17", "cy": "18", "r": "1.75", "fill": "none", "stroke-width": "2", "stroke-linecap": "round", "stroke-linejoin": "round", style: "stroke:var(--ic-line, currentColor);stroke-opacity:var(--ic-line-opacity, 1)" }),
])

export default ShippingIcon
