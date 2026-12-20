import { h } from "vue"
import { createIcon } from "../create-icon"

/** Akun */
export const AccountIcon = createIcon("AccountIcon", () => [
  h("circle", { "cx": "12", "cy": "8", "r": "4", "stroke": "none", style: "fill:var(--ic-body, currentColor);fill-opacity:var(--ic-body-opacity, 0.15)" }),
  h("path", { "d": "M5 19a7 6 0 0 1 14 0v.5a1.5 1.5 0 0 1-1.5 1.5h-11A1.5 1.5 0 0 1 5 19.5z", "stroke": "none", style: "fill:var(--ic-body, currentColor);fill-opacity:var(--ic-body-opacity, 0.15)" }),
  h("circle", { "cx": "12", "cy": "8", "r": "4", "fill": "none", "stroke-width": "2", "stroke-linecap": "round", "stroke-linejoin": "round", style: "stroke:var(--ic-line, currentColor);stroke-opacity:var(--ic-line-opacity, 1)" }),
  h("path", { "d": "M5 19a7 6 0 0 1 14 0v.5a1.5 1.5 0 0 1-1.5 1.5h-11A1.5 1.5 0 0 1 5 19.5z", "fill": "none", "stroke-width": "2", "stroke-linecap": "round", "stroke-linejoin": "round", style: "stroke:var(--ic-line, currentColor);stroke-opacity:var(--ic-line-opacity, 1)" }),
])

export default AccountIcon
