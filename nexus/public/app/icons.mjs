const lines={
 overview:'M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z',
 network:'M8 7l7 4m-7 6l7-4 M4 4h4v4H4z M4 16h4v4H4z M16 10h5v5h-5z',
 requests:'M6 3h9l4 4v14H6z M15 3v5h4 M9 12h7 M9 16h5',
 orders:'M3 7l9-4 9 4-9 4z M3 7v10l9 4 9-4V7 M12 11v10 M7.5 5l9 4',
 intel:'M3 19h18 M5 15l5-6 4 3 6-8 M15 4h5v5',
 plus:'M12 5v14 M5 12h14', arrow:'M5 12h14 M13 6l6 6-6 6',
 up:'M6 18L18 6 M7 6h11v11', down:'M5 9l7 7 7-7',
 clock:'M12 3a9 9 0 1 0 .01 0 M12 7v5l3 2',
 check:'M4 12l5 5L20 6', menu:'M3 6h18 M3 12h18 M3 18h18',
 globe:'M12 3a9 9 0 1 0 .01 0 M3 12h18 M12 3c-5 5-5 13 0 18 5-5 5-13 0-18',
 pulse:'M2 12h4l3-6 5 12 3-6h5',
 box:'M3 7l9-4 9 4-9 4z M3 7v11l9 4 9-4V7 M12 11v11',
 coins:'M4 7c0-4 12-4 12 0s-12 4-12 0 M4 7v4c0 4 12 4 12 0V7 M8 15v3c0 4 12 4 12 0v-6',
 pin:'M12 21s7-7 7-12a7 7 0 0 0-14 0c0 5 7 12 7 12z M12 7a2 2 0 1 0 .01 0',
 search:'M10 3a7 7 0 1 0 .01 0 M15 15l5 5',
 close:'M6 6l12 12 M18 6L6 18', exit:'M9 4H4v16h5 M9 12h12 M17 8l4 4-4 4',
 refresh:'M20 8a8 8 0 1 0 0 8 M20 3v5h-5', trace:'M12 2l8 3v6c0 6-3 8-8 11-5-3-8-5-8-11V5z M8 12l3 3 5-6',
 spark:'M12 2l2.4 7.6L22 12l-7.6 2.4L12 22l-2.4-7.6L2 12l7.6-2.4z',
 arrowback:'M19 12H5 M11 6l-6 6 6 6', download:'M12 3v12 M7 10l5 5 5-5 M4 17v4h16v-4',
 list:'M4 5h16 M4 12h16 M4 19h16', edit:'M4 17l-1 4 5-1L20 8l-4-4z',
 lock:'M6 10h12v11H6z M8 10V7a4 4 0 0 1 8 0v3', alert:'M12 3l10 18H2z M12 9v5 M12 17v1'
};
export const Icon={props:['name','size'],setup(props){return ()=>Vue.h('svg',{width:props.size||18,height:props.size||18,viewBox:'0 0 24 24',fill:'none',stroke:'currentColor','stroke-width':1.6,'stroke-linecap':'round','stroke-linejoin':'round','aria-hidden':'true'},[Vue.h('path',{d:lines[props.name]||lines.network})]);}};

