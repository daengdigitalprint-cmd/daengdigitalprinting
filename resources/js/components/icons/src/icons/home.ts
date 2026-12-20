import { h } from "vue"
import { createIcon } from "../create-icon"

/** Beranda */
export const HomeIcon = createIcon("HomeIcon", () => [
  h("path", { "d": "M4 10.5L12 4l8 6.5V19a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2z", "stroke": "none", style: "fill:var(--ic-body, currentColor);fill-opacity:var(--ic-body-opacity, 0.15)" }),
  h("path", { "d": "M4 10.5L12 4l8 6.5V19a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2z", "fill": "none", "stroke-width": "2", "stroke-linecap": "round", "stroke-linejoin": "round", style: "stroke:var(--ic-line, currentColor);stroke-opacity:var(--ic-line-opacity, 1)" }),
  h("path", { "d": "M10 21v-4.5a2 2 0 0 1 4 0V21", "fill": "none", "stroke-width": "2", "stroke-linecap": "round", "stroke-linejoin": "round", style: "stroke:var(--ic-line, currentColor);stroke-opacity:var(--ic-line-opacity, 1)" }),
])

export default HomeIcon
