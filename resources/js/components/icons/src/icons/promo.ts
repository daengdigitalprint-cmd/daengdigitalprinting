import { h } from "vue"
import { createIcon } from "../create-icon"

/** Promo */
export const PromoIcon = createIcon("PromoIcon", () => [
  h("path", { "d": "M6 4h4.6Q12 4 13 5l6 6q1 1 0 2l-6 6q-1 1-2 0l-6-6q-1-1-1-2.4V6q0-2 2-2z", "stroke": "none", style: "fill:var(--ic-body, currentColor);fill-opacity:var(--ic-body-opacity, 0.15)" }),
  h("path", { "d": "M6 4h4.6Q12 4 13 5l6 6q1 1 0 2l-6 6q-1 1-2 0l-6-6q-1-1-1-2.4V6q0-2 2-2z", "fill": "none", "stroke-width": "2", "stroke-linecap": "round", "stroke-linejoin": "round", style: "stroke:var(--ic-line, currentColor);stroke-opacity:var(--ic-line-opacity, 1)" }),
  h("circle", { "cx": "8.5", "cy": "8.5", "r": "1.4", "stroke": "none", style: "fill:var(--ic-line, currentColor);fill-opacity:var(--ic-line-opacity, 1)" }),
])

export default PromoIcon
