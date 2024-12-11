import { picoapp } from "picoapp";

import button from "./components/button";

const components = {
  button,
};

const state = {
  isOpen: false,
};

export default picoapp(components, state);

console.log("Hello World!");
