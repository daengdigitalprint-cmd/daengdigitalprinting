import { h } from "vue"
import { createIcon } from "../create-icon"

/** Proses cepat */
export const FastProcessIcon = createIcon("FastProcessIcon", () => [
  h("circle", { "cx": "14", "cy": "14", "r": "7", "stroke": "none", style: "fill:var(--ic-body, currentColor);fill-opacity:var(--ic-body-opacity, 0.15)" }),
  h("circle", { "cx": "14", "cy": "14", "r": "7", "fill": "none", "stroke-width": "2", "stroke-linecap": "round", "stroke-linejoin": "round", style: "stroke:var(--ic-line, currentColor);stroke-opacity:var(--ic-line-opacity, 1)" }),
  h("path", { "d": "M12 3.5h4M14 3.5V7", "fill": "none", "stroke-width": "2", "stroke-linecap": "round", "stroke-linejoin": "round", style: "stroke:var(--ic-line, currentColor);stroke-opacity:var(--ic-line-opacity, 1)" }),
  h("path", { "d": "M14 10.5V14l2.2 1.6", "fill": "none", "stroke-width": "2", "stroke-linecap": "round", "stroke-linejoin": "round", style: "stroke:var(--ic-line, currentColor);stroke-opacity:var(--ic-line-opacity, 1)" }),
  h("path", { "d": "M3 11h2M3 15h1.5", "fill": "none", "stroke-width": "2", "stroke-linecap": "round", "stroke-linejoin": "round", style: "stroke:var(--ic-line, currentColor);stroke-opacity:var(--ic-line-opacity, 1)" }),
])

export default FastProcessIcon
