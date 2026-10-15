import React from "react";
import HeaderComoponent from "../../Components/headercomponent/HeaderComoponent";

import "./GraphLayout.css"
import { Outlet } from "react-router-dom";


function GraphLayout() {
  return (
    <div className="graph-layout-main">
      <HeaderComoponent />
      <div className="graph-layout-inner">
        <Outlet />
      </div>

    </div>
  );
}

export default GraphLayout;


