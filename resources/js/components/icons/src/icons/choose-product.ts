import { h } from "vue"
import { createIcon } from "../create-icon"

/** Tentukan pilihan */
export const ChooseProductIcon = createIcon("ChooseProductIcon", () => [
  h("rect", { "x": "4", "y": "4", "width": "6.5", "height": "6.5", "rx": "2", "stroke": "none", style: "fill:var(--ic-body, currentColor);fill-opacity:var(--ic-body-opacity, 0.15)" }),
  h("rect", { "x": "13.5", "y": "4", "width": "6.5", "height": "6.5", "rx": "2", "stroke": "none", style: "fill:var(--ic-body, currentColor);fill-opacity:var(--ic-body-opacity, 0.15)" }),
  h("rect", { "x": "4", "y": "13.5", "width": "6.5", "height": "6.5", "rx": "2", "stroke": "none", style: "fill:var(--ic-body, currentColor);fill-opacity:var(--ic-body-opacity, 0.15)" }),
  h("rect", { "x": "4", "y": "4", "width": "6.5", "height": "6.5", "rx": "2", "fill": "none", "stroke-width": "2", "stroke-linecap": "round", "stroke-linejoin": "round", style: "stroke:var(--ic-line, currentColor);stroke-opacity:var(--ic-line-opacity, 1)" }),
  h("rect", { "x": "13.5", "y": "4", "width": "6.5", "height": "6.5", "rx": "2", "fill": "none", "stroke-width": "2", "stroke-linecap": "round", "stroke-linejoin": "round", style: "stroke:var(--ic-line, currentColor);stroke-opacity:var(--ic-line-opacity, 1)" }),
  h("rect", { "x": "4", "y": "13.5", "width": "6.5", "height": "6.5", "rx": "2", "fill": "none", "stroke-width": "2", "stroke-linecap": "round", "stroke-linejoin": "round", style: "stroke:var(--ic-line, currentColor);stroke-opacity:var(--ic-line-opacity, 1)" }),
  h("circle", { "cx": "16.75", "cy": "16.75", "r": "3.75", "fill": "none", "stroke-width": "2", "stroke-linecap": "round", "stroke-linejoin": "round", style: "stroke:var(--ic-line, currentColor);stroke-opacity:var(--ic-line-opacity, 1)" }),
  h("path", { "d": "M15 16.9l1.2 1.2 2.3-2.5", "fill": "none", "stroke-width": "2", "stroke-linecap": "round", "stroke-linejoin": "round", style: "stroke:var(--ic-line, currentColor);stroke-opacity:var(--ic-line-opacity, 1)" }),
])

export default ChooseProductIcon
