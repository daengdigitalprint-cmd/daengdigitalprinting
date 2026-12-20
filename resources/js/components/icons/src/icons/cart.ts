import { h } from "vue"
import { createIcon } from "../create-icon"

/** Keranjang */
export const CartIcon = createIcon("CartIcon", () => [
  h("path", { "d": "M5.9 8h14.6l-1.7 6.3a1.5 1.5 0 0 1-1.5 1.1H8.7a1.5 1.5 0 0 1-1.5-1.2z", "stroke": "none", style: "fill:var(--ic-body, currentColor);fill-opacity:var(--ic-body-opacity, 0.15)" }),
  h("path", { "d": "M3 4h2l2.2 10.2a1.5 1.5 0 0 0 1.5 1.2h8.6a1.5 1.5 0 0 0 1.5-1.1L20.5 8H5.9", "fill": "none", "stroke-width": "2", "stroke-linecap": "round", "stroke-linejoin": "round", style: "stroke:var(--ic-line, currentColor);stroke-opacity:var(--ic-line-opacity, 1)" }),
  h("circle", { "cx": "9", "cy": "19.5", "r": "1.6", "stroke": "none", style: "fill:var(--ic-line, currentColor);fill-opacity:var(--ic-line-opacity, 1)" }),
  h("circle", { "cx": "17", "cy": "19.5", "r": "1.6", "stroke": "none", style: "fill:var(--ic-line, currentColor);fill-opacity:var(--ic-line-opacity, 1)" }),
])

export default CartIcon
