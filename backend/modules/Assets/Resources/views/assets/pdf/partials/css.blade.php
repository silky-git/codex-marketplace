<style type="text/css">
    * {
        margin: 0;
        padding: 0;
    }

    body {
        font-size: 13px;
        font-weight: 400;
    }

    a {
        color: #252525;
        text-decoration: none;
        outline: none;
        cursor: pointer;
    }

    a:hover {
        text-decoration: none;
    }

    a:active {
        outline: none;
    }

    img {
        border: none;
    }

    hr {
        border: 0 #ccc solid;
        border-top-width: 1px;
        clear: both;
        height: 0;
    }

    h1,
    h2,
    h3,
    h4,
    h5,
    h6 {
        font-weight: 100;
    }

    h1,
    h2,
    h3,
    h4,
    h5,
    h6,
    p {
        padding-bottom: 5px;
        color: #252525;
    }

    h1 {
        font-size: 28px;
    }

    h2 {
        font-size: 24px;
    }

    h3 {
        font-size: 20px;
    }

    h4 {
        font-size: 17px;
    }

    h5 {
        font-size: 14px;
    }

    h6 {
        font-size: 12px;
    }

    /*commen classes */
    .clear {
        font-size: 1%;
        clear: both;
        height: 1%;
    }

    .left {
        float: left;
        display: inline;
    }

    .right {
        float: right;
        display: inline;
    }

    .hidden {
        display: none;
    }

    .theme-color-a {
        background: #f7f7f7;
    }

    .theme-color-b {
        background: #b6daff;
    }

    .theme-color-c {
        background: #edf9bb;
    }

    .barrow {
        background: url(images/crumbs.gif) no-repeat left;
        padding-left: 12px;
        font-size: 12px;
        margin-top: 5px;
    }

    .small-txt {
        font-size: 11px;
    }

    .text-normal {
        font-weight: normal;
    }

    .mid-txt {
        font-size: 14px;
    }

    .large-txt {
        font-size: 18px;
    }

    .gray-txt {
        color: #666;
    }

    .btn-text {
        border-bottom: 1px solid #0189de;
        display: inline-block;
        padding-right: 0;
        padding-bottom: 0;
        padding-left: 0;
    }

    .btn-text:focus,
    .btn-text:active {
        color: #0189de;
    }

    .paragraph ul,
    .paragraph ol {
        padding-left: 20px;
        margin-bottom: 5px;
    }

    .paragraph ul {
        list-style: disc;
    }

    /*footer*/
    .footer {
        color: #fff;
        margin: 0 auto;
        padding: 35px 0;
        position: relative;
    }

    .bottom-nav a {
        color: #333;
    }

    .bottom-nav a:hover {
        color: #000;
    }

    .bottom-nav {
        padding: 8px 15px;
        border-left: 2px solid #ddd;
    }

    .bottom-nav p {
        font-size: 11px;
        padding-bottom: 10px;
    }

    .bottom-nav p span {
        padding: 0 5px;
    }

    .footer-logo {
        padding: 0 15px;
    }

    .text-right {
        text-align: right;
    }

    .float-right {
        float: right;
    }

    .float-left {
        float: right;
    }

    .text-left {
        text-align: left;
    }

    span.summary-currency {
        font-size: 70%;
        color: #999;
        font-weight: 700;
    }

    .overflow-visible {
        overflow: visible !important;
    }

    .w-100 {
        width: 100% !important;
    }

    .w-50 {
        width: 50% !important;
    }

    .w-0 {
        width: 0 !important;
    }

    [data-simplebar] {
        position: relative;
        flex-direction: column;
        flex-wrap: wrap;
        justify-content: flex-start;
        align-content: flex-start;
        align-items: flex-start;
    }

    .simplebar-wrapper {
        overflow: hidden;
        width: inherit;
        height: inherit;
        max-width: inherit;
        max-height: inherit;
    }

    .simplebar-mask {
        direction: inherit;
        position: absolute;
        overflow: hidden;
        padding: 0;
        margin: 0;
        left: 0;
        top: 0;
        bottom: 0;
        right: 0;
        width: auto !important;
        height: auto !important;
        z-index: 0;
    }

    .simplebar-offset {
        direction: inherit !important;
        box-sizing: inherit !important;
        resize: none !important;
        position: absolute;
        top: 0;
        left: 0;
        bottom: 0;
        right: 0;
        padding: 0;
        margin: 0;
        -webkit-overflow-scrolling: touch;
    }

    .simplebar-content-wrapper {
        direction: inherit;
        box-sizing: border-box !important;
        position: relative;
        display: block;
        height: 100%;
        width: auto;
        visibility: visible;
        overflow: auto;
        max-width: 100%;
        max-height: 100%;
    }

    .simplebar-content:after,
    .simplebar-content:before {
        content: " ";
        display: table;
    }

    .simplebar-placeholder {
        max-height: 100%;
        max-width: 100%;
        width: 100%;
        pointer-events: none;
    }

    .simplebar-height-auto-observer-wrapper {
        box-sizing: inherit !important;
        height: 100%;
        width: 100%;
        max-width: 1px;
        position: relative;
        float: left;
        max-height: 1px;
        overflow: hidden;
        z-index: -1;
        padding: 0;
        margin: 0;
        pointer-events: none;
        flex-grow: inherit;
        flex-shrink: 0;
        flex-basis: 0;
    }

    .simplebar-height-auto-observer {
        box-sizing: inherit;
        display: block;
        opacity: 0;
        position: absolute;
        top: 0;
        left: 0;
        height: 1000%;
        width: 1000%;
        min-height: 1px;
        min-width: 1px;
        overflow: hidden;
        pointer-events: none;
        z-index: -1;
    }

    .simplebar-track {
        z-index: 1;
        position: absolute;
        bottom: 0;
        pointer-events: none;
        overflow: hidden;
    }

    .ltr .simplebar-track {
        right: 0;
    }

    .rtl .simplebar-track {
        left: 0;
    }

    [data-simplebar].simplebar-dragging .simplebar-track {
        pointer-events: all;
    }

    .simplebar-scrollbar {
        position: absolute;
        right: 2px;
        width: 7px;
        min-height: 10px;
    }

    .simplebar-scrollbar:before {
        position: absolute;
        content: "";
        background: rgba(0, 0, 0, 0.7);
        border-radius: 7px;
        left: 0;
        right: 0;
        opacity: 0;
        transition: opacity 0.2s linear;
    }

    .simplebar-scrollbar:hover:before,
    .simplebar-scrollbar:focus:before {
        background: black;
    }

    .simplebar-dragging .simplebar-track .simplebar-scrollbar:before {
        background: black;
    }

    .simplebar-track .simplebar-scrollbar.simplebar-visible:before {
        opacity: 0.5;
        transition: opacity 0s linear;
    }

    .simplebar-track.simplebar-vertical {
        top: 0;
        width: 11px;
    }

    .simplebar-track.simplebar-vertical .simplebar-scrollbar:before {
        top: 2px;
        bottom: 2px;
    }

    .simplebar-track.simplebar-horizontal {
        left: 0;
        height: 11px;
    }

    .simplebar-track.simplebar-horizontal .simplebar-scrollbar:before {
        height: 100%;
        left: 2px;
        right: 2px;
    }

    .simplebar-track.simplebar-horizontal .simplebar-scrollbar {
        right: auto;
        left: 0;
        top: 2px;
        height: 7px;
        min-height: 0;
        min-width: 10px;
        width: auto;
    }

    [data-simplebar-direction=rtl] .simplebar-track.simplebar-vertical {
        right: auto;
        left: 0;
    }

    .hs-dummy-scrollbar-size {
        direction: rtl;
        position: fixed;
        opacity: 0;
        visibility: hidden;
        height: 500px;
        width: 500px;
        overflow-y: hidden;
        overflow-x: scroll;
    }

    .px-2 {
        padding-right: 10px !important;
        padding-left: 10px !important;
    }

    .d-flex {
        display: flex !important;
    }

    .d-none {
        display: none !important;
    }

    .d-inline-flex {
        display: inline-flex !important;
    }

    @media (min-width: 576px) {
        .d-sm-none {
            display: none !important;
        }

        .d-sm-inline {
            display: inline !important;
        }

        .d-sm-inline-block {
            display: inline-block !important;
        }

        .d-sm-block {
            display: block !important;
        }

        .d-sm-table {
            display: table !important;
        }

        .d-sm-table-row {
            display: table-row !important;
        }

        .d-sm-table-cell {
            display: table-cell !important;
        }

        .d-sm-flex {
            display: flex !important;
        }

        .d-sm-inline-flex {
            display: inline-flex !important;
        }
    }

    @media (min-width: 768px) {
        .d-md-none {
            display: none !important;
        }

        .d-md-inline {
            display: inline !important;
        }

        .d-md-inline-block {
            display: inline-block !important;
        }

        .d-md-block {
            display: block !important;
        }

        .d-md-table {
            display: table !important;
        }

        .d-md-table-row {
            display: table-row !important;
        }

        .d-md-table-cell {
            display: table-cell !important;
        }

        .d-md-flex {
            display: flex !important;
        }

        .d-md-inline-flex {
            display: inline-flex !important;
        }
    }

    @media (min-width: 992px) {
        .d-lg-none {
            display: none !important;
        }

        .d-lg-inline {
            display: inline !important;
        }

        .d-lg-inline-block {
            display: inline-block !important;
        }

        .d-lg-block {
            display: block !important;
        }

        .d-lg-table {
            display: table !important;
        }

        .d-lg-table-row {
            display: table-row !important;
        }

        .d-lg-table-cell {
            display: table-cell !important;
        }

        .d-lg-flex {
            display: flex !important;
        }

        .d-lg-inline-flex {
            display: inline-flex !important;
        }
    }

    @media (min-width: 1200px) {
        .d-xl-none {
            display: none !important;
        }

        .d-xl-inline {
            display: inline !important;
        }

        .d-xl-inline-block {
            display: inline-block !important;
        }

        .d-xl-block {
            display: block !important;
        }

        .d-xl-table {
            display: table !important;
        }

        .d-xl-table-row {
            display: table-row !important;
        }

        .d-xl-table-cell {
            display: table-cell !important;
        }

        .d-xl-flex {
            display: flex !important;
        }

        .d-xl-inline-flex {
            display: inline-flex !important;
        }
    }

    .flex-row {
        flex-direction: row !important;
    }

    .flex-column {
        flex-direction: column !important;
    }

    .flex-row-reverse {
        flex-direction: row-reverse !important;
    }

    .flex-column-reverse {
        flex-direction: column-reverse !important;
    }

    .flex-wrap {
        flex-wrap: wrap !important;
    }

    .flex-nowrap {
        flex-wrap: nowrap !important;
    }

    .flex-wrap-reverse {
        flex-wrap: wrap-reverse !important;
    }

    .flex-fill {
        flex: 1 1 auto !important;
    }

    .flex-grow-0 {
        flex-grow: 0 !important;
    }

    .flex-grow-1 {
        flex-grow: 1 !important;
    }

    .flex-shrink-0 {
        flex-shrink: 0 !important;
    }

    .flex-shrink-1 {
        flex-shrink: 1 !important;
    }

    .justify-content-start {
        justify-content: flex-start !important;
    }

    .justify-content-end {
        justify-content: flex-end !important;
    }

    .justify-content-center {
        justify-content: center !important;
    }

    .flex-row {
        flex-direction: row !important;
    }

    .flex-column {
        flex-direction: column !important;
    }

    .flex-row-reverse {
        flex-direction: row-reverse !important;
    }

    .flex-column-reverse {
        flex-direction: column-reverse !important;
    }

    .flex-wrap {
        flex-wrap: wrap !important;
    }

    .flex-nowrap {
        flex-wrap: nowrap !important;
    }

    .flex-wrap-reverse {
        flex-wrap: wrap-reverse !important;
    }

    .flex-fill {
        flex: 1 1 auto !important;
    }

    .flex-grow-0 {
        flex-grow: 0 !important;
    }

    .flex-grow-1 {
        flex-grow: 1 !important;
    }

    .flex-shrink-0 {
        flex-shrink: 0 !important;
    }

    .flex-shrink-1 {
        flex-shrink: 1 !important;
    }

    .justify-content-start {
        justify-content: flex-start !important;
    }

    .justify-content-end {
        justify-content: flex-end !important;
    }

    .justify-content-center {
        justify-content: center !important;
    }

    .justify-content-between {
        justify-content: space-between !important;
    }

    .justify-content-around {
        justify-content: space-around !important;
    }

    .align-items-start {
        align-items: flex-start !important;
    }

    .align-items-end {
        align-items: flex-end !important;
    }

    .align-items-center {
        align-items: center !important;
    }

    .align-items-baseline {
        align-items: baseline !important;
    }

    .align-items-stretch {
        align-items: stretch !important;
    }

    .align-content-start {
        align-content: flex-start !important;
    }

    .align-content-end {
        align-content: flex-end !important;
    }

    .align-content-center {
        align-content: center !important;
    }

    .align-content-between {
        align-content: space-between !important;
    }

    .align-content-around {
        align-content: space-around !important;
    }

    .align-content-stretch {
        align-content: stretch !important;
    }

    .align-self-auto {
        align-self: auto !important;
    }

    .align-self-start {
        align-self: flex-start !important;
    }

    .align-self-end {
        align-self: flex-end !important;
    }

    .align-self-center {
        align-self: center !important;
    }

    .align-self-baseline {
        align-self: baseline !important;
    }

    .align-self-stretch {
        align-self: stretch !important;
    }

    @media (min-width: 576px) {
        .flex-sm-row {
            flex-direction: row !important;
        }

        .flex-sm-column {
            flex-direction: column !important;
        }

        .flex-sm-row-reverse {
            flex-direction: row-reverse !important;
        }

        .flex-sm-column-reverse {
            flex-direction: column-reverse !important;
        }

        .flex-sm-wrap {
            flex-wrap: wrap !important;
        }

        .flex-sm-nowrap {
            flex-wrap: nowrap !important;
        }

        .flex-sm-wrap-reverse {
            flex-wrap: wrap-reverse !important;
        }

        .flex-sm-fill {
            flex: 1 1 auto !important;
        }

        .flex-sm-grow-0 {
            flex-grow: 0 !important;
        }

        .flex-sm-grow-1 {
            flex-grow: 1 !important;
        }

        .flex-sm-shrink-0 {
            flex-shrink: 0 !important;
        }

        .flex-sm-shrink-1 {
            flex-shrink: 1 !important;
        }

        .justify-content-sm-start {
            justify-content: flex-start !important;
        }

        .justify-content-sm-end {
            justify-content: flex-end !important;
        }

        .justify-content-sm-center {
            justify-content: center !important;
        }

        .justify-content-sm-between {
            justify-content: space-between !important;
        }

        .justify-content-sm-around {
            justify-content: space-around !important;
        }

        .align-items-sm-start {
            align-items: flex-start !important;
        }

        .align-items-sm-end {
            align-items: flex-end !important;
        }

        .align-items-sm-center {
            align-items: center !important;
        }

        .align-items-sm-baseline {
            align-items: baseline !important;
        }

        .align-items-sm-stretch {
            align-items: stretch !important;
        }

        .align-content-sm-start {
            align-content: flex-start !important;
        }

        .align-content-sm-end {
            align-content: flex-end !important;
        }

        .align-content-sm-center {
            align-content: center !important;
        }

        .align-content-sm-between {
            align-content: space-between !important;
        }

        .align-content-sm-around {
            align-content: space-around !important;
        }

        .align-content-sm-stretch {
            align-content: stretch !important;
        }

        .align-self-sm-auto {
            align-self: auto !important;
        }

        .align-self-sm-start {
            align-self: flex-start !important;
        }

        .align-self-sm-end {
            align-self: flex-end !important;
        }

        .align-self-sm-center {
            align-self: center !important;
        }

        .align-self-sm-baseline {
            align-self: baseline !important;
        }

        .align-self-sm-stretch {
            align-self: stretch !important;
        }
    }

    @media (min-width: 768px) {
        .flex-md-row {
            flex-direction: row !important;
        }

        .flex-md-column {
            flex-direction: column !important;
        }

        .flex-md-row-reverse {
            flex-direction: row-reverse !important;
        }

        .flex-md-column-reverse {
            flex-direction: column-reverse !important;
        }

        .flex-md-wrap {
            flex-wrap: wrap !important;
        }

        .flex-md-nowrap {
            flex-wrap: nowrap !important;
        }

        .flex-md-wrap-reverse {
            flex-wrap: wrap-reverse !important;
        }

        .flex-md-fill {
            flex: 1 1 auto !important;
        }

        .flex-md-grow-0 {
            flex-grow: 0 !important;
        }

        .flex-md-grow-1 {
            flex-grow: 1 !important;
        }

        .flex-md-shrink-0 {
            flex-shrink: 0 !important;
        }

        .flex-md-shrink-1 {
            flex-shrink: 1 !important;
        }

        .justify-content-md-start {
            justify-content: flex-start !important;
        }

        .justify-content-md-end {
            justify-content: flex-end !important;
        }

        .justify-content-md-center {
            justify-content: center !important;
        }

        .justify-content-md-between {
            justify-content: space-between !important;
        }

        .justify-content-md-around {
            justify-content: space-around !important;
        }

        .align-items-md-start {
            align-items: flex-start !important;
        }

        .align-items-md-end {
            align-items: flex-end !important;
        }

        .align-items-md-center {
            align-items: center !important;
        }

        .align-items-md-baseline {
            align-items: baseline !important;
        }

        .align-items-md-stretch {
            align-items: stretch !important;
        }

        .align-content-md-start {
            align-content: flex-start !important;
        }

        .align-content-md-end {
            align-content: flex-end !important;
        }

        .align-content-md-center {
            align-content: center !important;
        }

        .align-content-md-between {
            align-content: space-between !important;
        }

        .align-content-md-around {
            align-content: space-around !important;
        }

        .align-content-md-stretch {
            align-content: stretch !important;
        }

        .align-self-md-auto {
            align-self: auto !important;
        }

        .align-self-md-start {
            align-self: flex-start !important;
        }

        .align-self-md-end {
            align-self: flex-end !important;
        }

        .align-self-md-center {
            align-self: center !important;
        }

        .align-self-md-baseline {
            align-self: baseline !important;
        }

        .align-self-md-stretch {
            align-self: stretch !important;
        }
    }

    @media (min-width: 992px) {
        .flex-lg-row {
            flex-direction: row !important;
        }

        .flex-lg-column {
            flex-direction: column !important;
        }

        .flex-lg-row-reverse {
            flex-direction: row-reverse !important;
        }

        .flex-lg-column-reverse {
            flex-direction: column-reverse !important;
        }

        .flex-lg-wrap {
            flex-wrap: wrap !important;
        }

        .flex-lg-nowrap {
            flex-wrap: nowrap !important;
        }

        .flex-lg-wrap-reverse {
            flex-wrap: wrap-reverse !important;
        }

        .flex-lg-fill {
            flex: 1 1 auto !important;
        }

        .flex-lg-grow-0 {
            flex-grow: 0 !important;
        }

        .flex-lg-grow-1 {
            flex-grow: 1 !important;
        }

        .flex-lg-shrink-0 {
            flex-shrink: 0 !important;
        }

        .flex-lg-shrink-1 {
            flex-shrink: 1 !important;
        }

        .justify-content-lg-start {
            justify-content: flex-start !important;
        }

        .justify-content-lg-end {
            justify-content: flex-end !important;
        }

        .justify-content-lg-center {
            justify-content: center !important;
        }

        .justify-content-lg-between {
            justify-content: space-between !important;
        }

        .justify-content-lg-around {
            justify-content: space-around !important;
        }

        .align-items-lg-start {
            align-items: flex-start !important;
        }

        .align-items-lg-end {
            align-items: flex-end !important;
        }

        .align-items-lg-center {
            align-items: center !important;
        }

        .align-items-lg-baseline {
            align-items: baseline !important;
        }

        .align-items-lg-stretch {
            align-items: stretch !important;
        }

        .align-content-lg-start {
            align-content: flex-start !important;
        }

        .align-content-lg-end {
            align-content: flex-end !important;
        }

        .align-content-lg-center {
            align-content: center !important;
        }

        .align-content-lg-between {
            align-content: space-between !important;
        }

        .align-content-lg-around {
            align-content: space-around !important;
        }

        .align-content-lg-stretch {
            align-content: stretch !important;
        }

        .align-self-lg-auto {
            align-self: auto !important;
        }

        .align-self-lg-start {
            align-self: flex-start !important;
        }

        .align-self-lg-end {
            align-self: flex-end !important;
        }

        .align-self-lg-center {
            align-self: center !important;
        }

        .align-self-lg-baseline {
            align-self: baseline !important;
        }

        .align-self-lg-stretch {
            align-self: stretch !important;
        }
    }

    @media (min-width: 1200px) {
        .flex-xl-row {
            flex-direction: row !important;
        }

        .flex-xl-column {
            flex-direction: column !important;
        }

        .flex-xl-row-reverse {
            flex-direction: row-reverse !important;
        }

        .flex-xl-column-reverse {
            flex-direction: column-reverse !important;
        }

        .flex-xl-wrap {
            flex-wrap: wrap !important;
        }

        .flex-xl-nowrap {
            flex-wrap: nowrap !important;
        }

        .flex-xl-wrap-reverse {
            flex-wrap: wrap-reverse !important;
        }

        .flex-xl-fill {
            flex: 1 1 auto !important;
        }

        .flex-xl-grow-0 {
            flex-grow: 0 !important;
        }

        .flex-xl-grow-1 {
            flex-grow: 1 !important;
        }

        .flex-xl-shrink-0 {
            flex-shrink: 0 !important;
        }

        .flex-xl-shrink-1 {
            flex-shrink: 1 !important;
        }

        .justify-content-xl-start {
            justify-content: flex-start !important;
        }

        .justify-content-xl-end {
            justify-content: flex-end !important;
        }

        .justify-content-xl-center {
            justify-content: center !important;
        }

        .justify-content-xl-between {
            justify-content: space-between !important;
        }

        .justify-content-xl-around {
            justify-content: space-around !important;
        }

        .align-items-xl-start {
            align-items: flex-start !important;
        }

        .align-items-xl-end {
            align-items: flex-end !important;
        }

        .align-items-xl-center {
            align-items: center !important;
        }

        .align-items-xl-baseline {
            align-items: baseline !important;
        }

        .align-items-xl-stretch {
            align-items: stretch !important;
        }

        .align-content-xl-start {
            align-content: flex-start !important;
        }

        .align-content-xl-end {
            align-content: flex-end !important;
        }

        .align-content-xl-center {
            align-content: center !important;
        }

        .align-content-xl-between {
            align-content: space-between !important;
        }

        .align-content-xl-around {
            align-content: space-around !important;
        }

        .align-content-xl-stretch {
            align-content: stretch !important;
        }

        .align-self-xl-auto {
            align-self: auto !important;
        }

        .align-self-xl-start {
            align-self: flex-start !important;
        }

        .align-self-xl-end {
            align-self: flex-end !important;
        }

        .align-self-xl-center {
            align-self: center !important;
        }

        .align-self-xl-baseline {
            align-self: baseline !important;
        }

        .align-self-xl-stretch {
            align-self: stretch !important;
        }
    }

    .btn-group-flex,
    .btn-group-vertical-flex {
        position: relative;
        display: inline-flex;
        vertical-align: middle;
    }

    .btn-group-vertical-flex>.btn,
    .btn-group-flex>.btn {
        position: relative;
        flex: 1 1 auto;
    }

    .input-group-flex {
        position: relative;
        display: flex;
        flex-wrap: wrap;
        align-items: stretch;
        width: 100%;
    }

    .input-group-flex>.custom-file,
    .input-group-flex>.custom-select,
    .input-group-flex>.form-control,
    .input-group-flex>.form-control-plaintext {
        position: relative;
        -ms-flex: 1 1 0%;
        flex: 1 1 0%;
        min-width: 0;
        margin-bottom: 0;
    }

    .input-group-flex-prepend {
        margin-right: -1px;
    }

    .input-group-flex-append {
        margin-left: -1px;
    }

    .input-group-flex-append,
    .input-group-flex-prepend {
        display: -ms-flexbox;
        display: flex;
    }

    .opacity-50 {
        opacity: 0.5;
    }

    .font-weight-bold {
        font-weight: 700 !important;
    }

    .font-weight-medium {
        font-weight: 500 !important;
    }

    #notifications-dropdown-wrapper .notifications-title {
        margin-top: 0;
        display: block;
        padding: 10px 14px;
        font-weight: 600;
        margin-bottom: 0;
        font-size: 14px;
        color: #3a3e63;
        background-color: #f6f9fc;
        white-space: nowrap;
        border-bottom: 1px solid #dee2e6 !important;
    }

    #notifications-dropdown-wrapper .notifications-dropdown-wrap {
        color: #212529;
        list-style: none;
        background-color: #fff;
        background-clip: padding-box;
        min-width: 160px;
        padding: 0;
        margin: 0;
        font-size: 13px;
        border: none;
        border-radius: 2px;
        box-shadow: 0 0 7px 3px rgba(0, 0, 0, 0.1);
    }

    #notifications-dropdown-wrapper .notifications-btn {
        display: block;
        width: 100%;
        clear: both;
        font-weight: 400;
        white-space: nowrap;
        background-color: transparent;
        border: 0;
        border-top: 1px solid #dee2e6 !important;
        text-align: center !important;
        color: #3a3e63;
        padding: 3px 12px;
        transition: all 0.2s ease-in-out;
        border-bottom: 1px solid rgba(0, 0, 0, 0.04);
        min-height: 40px;
        line-height: 40px;
        text-transform: capitalize;
    }

    #notifications-dropdown-wrapper .notifications-btn i {
        transition: all 0.2s ease-in-out;
        color: #a1a5c8;
        font-size: 22px;
        vertical-align: middle;
        margin-right: 6px;
    }

    #notifications-dropdown-wrapper .list-group {
        display: flex;
        flex-direction: column;
        padding-left: 0;
        margin-bottom: 0;
    }

    #notifications-dropdown-wrapper .bg-light {
        background-color: #f6f9fc !important;
    }

    #notifications-dropdown-wrapper a.bg-light:hover {
        background-color: #d0e0ef !important;
    }

    #notifications-dropdown-wrapper .text-muted {
        color: #6167a2 !important;
    }

    #notifications-dropdown-wrapper .message-content {
        margin-top: 0;
        margin-bottom: 1rem;
    }

    #notifications-dropdown-wrapper .notifcation-list {
        max-height: 300px;
        min-width: 260px;
        margin: 0;
        position: relative;
        border-radius: 0 !important;
    }

    #notifications-dropdown-wrapper .notifications-list .notification-item {
        background: #f6f9fc;
        padding: 15px;
        border-width: 5px !important;
        margin-bottom: 8px;
    }

    #notifications-dropdown-wrapper .notifications-list .notification-item .dismiss-icon {
        position: relative;
        margin-top: -8px;
    }

    #notifications-dropdown-wrapper .notifications-list .notification-item .dismiss-icon a {
        display: flex;
        align-items: center;
    }

    #notifications-dropdown-wrapper .notifications-list .notification-item .dismiss-icon a span {
        opacity: 0;
        transition: 0.3s all;
    }

    @media (max-width: 991.98px) {
        #notifications-dropdown-wrapper .notifications-list .notification-item .dismiss-icon a span {
            display: none;
        }
    }

    #notifications-dropdown-wrapper .notifications-list .notification-item .dismiss-icon a i {
        font-size: 22px;
    }

    #notifications-dropdown-wrapper .notifications-list .notification-item .dismiss-icon a:hover span {
        opacity: 1;
    }

    #notifications-dropdown-wrapper .notifications-list .notification-item .notification-meta {
        font-size: 12px;
    }

    #notifications-dropdown-wrapper .notifications-list .notification-item:last-child {
        margin-bottom: 0;
    }

    #notifications-dropdown-wrapper .notifications-list .notification-item.notification-item-hover {
        background: #fff;
        margin-bottom: 0;
    }

    #notifications-dropdown-wrapper .notifications-list .notification-item.notification-item-hover .notification-meta .link {
        display: none;
    }

    #notifications-dropdown-wrapper .notifications-list .notification-item.notification-item-hover:hover {
        background-color: #f6f9fc;
    }

    #notifications-dropdown-wrapper .notifications-list .notification-item.notification-item-hover:hover .link {
        display: block;
    }

    #notifications-dropdown-wrapper .notifications-list .notification-item.notification-item-hover:hover .date {
        display: none;
    }

    #notifications-dropdown-wrapper .notifications-list .notification-item.notification-item-group .notification-meta .link {
        display: block !important;
    }

    #notifications-dropdown-wrapper .notifications-loader {
        width: 100%;
        height: 100%;
        position: absolute;
        top: 0;
        left: 0;
        display: none;
        background: #fff;
        min-height: 120px;
        z-index: 0;
    }

    #notifications-dropdown-wrapper .notifications-loader .loading-partial {
        background: #fff;
        width: 100%;
        height: 90%;
        align-items: center;
        justify-content: center;
        min-height: 120px;
    }

    #notifications-dropdown-wrapper .notifications-bg {
        width: 100%;
        height: 100%;
        position: absolute;
        top: 0;
        left: 0;
        background: #fff;
        z-index: -1;
    }

    #notifications-dropdown-wrapper.open .notifications-dropdown-wrap.loading {
        min-height: 250px;
        display: flex;
        flex-direction: column;
    }

    #notifications-dropdown-wrapper.open .notifications-dropdown-wrap.loading .alert {
        display: none;
    }

    #notifications-dropdown-wrapper.open .notifications-dropdown-wrap.loading .notifications-wrap {
        flex-grow: 1;
        min-height: 90px;
    }

    #notifications-dropdown-wrapper.open .notifications-dropdown-wrap.loading .notifications-loader {
        display: flex;
    }

    #notifications-dropdown-wrapper.open .notifications-dropdown-wrap.loading .notifications-list {
        display: none;
        min-height: 250px;
    }

    #notifications-dropdown-wrapper.open .notifications-dropdown-wrap.loading .notifications-title,
    #notifications-dropdown-wrapper.open .notifications-dropdown-wrap.loading .notifications-btn {
        z-index: 1;
        position: relative;
    }

    #notifications-dropdown-wrapper #group-back-btn>.btn {
        display: inline-block;
        text-align: center;
        vertical-align: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
        font-size: 14px !important;
        line-height: 1.5;
        border-radius: 0;
        background-color: #e9ecef;
        border-color: #e9ecef;
        transition: all 0.2s ease-in-out;
        font-weight: 500 !important;
        cursor: pointer;
        position: relative;
        width: auto !important;
        padding: 6px 14.45px 6px 47.15px !important;
        color: #6167a2 !important;
    }

    #notifications-dropdown-wrapper #group-back-btn>.btn:hover {
        color: #212529;
        background-color: #d3d9df;
        border-color: #cbd3da;
    }

    #notifications-dropdown-wrapper #group-back-btn>.btn i {
        right: -1px;
        position: absolute;
        top: -1px;
        left: -1px;
        background: rgba(0, 33, 125, 0.1);
        width: 35px;
        height: 35px;
        display: inline-block;
        vertical-align: middle;
        line-height: 35px;
        font-size: 20px;
    }

    .col-date-time {
        display: flex;
    }

    .col-date-time>div {
        margin-bottom: 15px;
    }

    .col-date-time>div:first-child {
        float: none;
        flex-grow: 1;
    }

    .col-expand-select .btn-group,
    .col-expand-select .btn-group button,
    .col-expand-select .btn-group select,
    .col-expand-select .bootstrap-select {
        width: 100% !important;
        text-align: inherit;
    }

    .expand-form-control .form-control {
        min-width: 100%;
        width: 100% !important;
    }

    .clip-check-filter {
        padding-top: 24px !important;
    }

    .dropdown-menu>li {
        position: relative;
    }

    .dropdown-menu>li>.template_multi_menu {
        position: absolute;
        display: none;
    }

    .dropdown-menu>li>a.multiple_templates {
        text-align: inherit !important;
    }

    .dropdown-menu>li>.template_multi_menu>li>a.btn {
        text-align: inherit !important;
    }

    .dropdown-menu>li:hover>.template_multi_menu {
        display: block !important;
        top: 0 !important;
    }

    .form-row {
        margin-right: -5px;
        margin-left: -5px;
    }

    .input-group-flex-inputs {
        display: flex;
        flex-wrap: wrap;
        margin-right: -5px;
        margin-left: -5px;
    }

    .input-group-flex-inputs>.form-control:first-child,
    .input-group-flex-inputs>div:first-child {
        position: relative;
        -ms-flex: 1 1 auto;
        flex: 1 1 auto;
        width: 1%;
        margin-bottom: 0;
    }

    .input-group-flex-inputs>.form-control,
    .input-group-flex-inputs>div {
        padding-right: 5px;
        padding-left: 5px;
    }

    .col-input-m-0 input,
    .col-input-m-0 select,
    .col-input-m-0 textarea {
        margin-right: 0 !important;
        margin-left: 0 !important;
    }

    .mb-0 {
        margin-bottom: 0 !important;
    }

    /****************************
****      Vars
****************************/
    /****************************
****      Mixins & Functions
****************************/
    .fs-10 {
        font-size: 10px !important;
    }

    .fs-12 {
        font-size: 12px !important;
    }

    .fs-14 {
        font-size: 14px !important;
    }

    .fs-15 {
        font-size: 15px !important;
    }

    .fs-16 {
        font-size: 16px !important;
    }

    .fs-18 {
        font-size: 18px !important;
    }

    .fs-20 {
        font-size: 20px !important;
    }

    .fs-22 {
        font-size: 22px !important;
    }

    .fs-28 {
        font-size: 28px !important;
    }

    .fs-34 {
        font-size: 34px !important;
    }

    .fs-36 {
        font-size: 36px !important;
    }

    .fs-48 {
        font-size: 48px !important;
    }

    .fs-62 {
        font-size: 62px !important;
    }

    @media (min-width: 576px) {
        .fs-10-sm {
            font-size: 10px !important;
        }

        .fs-12-sm {
            font-size: 12px !important;
        }

        .fs-14-sm {
            font-size: 14px !important;
        }

        .fs-15-sm {
            font-size: 15px !important;
        }

        .fs-16-sm {
            font-size: 16px !important;
        }

        .fs-18-sm {
            font-size: 18px !important;
        }

        .fs-20-sm {
            font-size: 20px !important;
        }

        .fs-22-sm {
            font-size: 22px !important;
        }

        .fs-28-sm {
            font-size: 28px !important;
        }

        .fs-34-sm {
            font-size: 34px !important;
        }

        .fs-36-sm {
            font-size: 36px !important;
        }

        .fs-48-sm {
            font-size: 48px !important;
        }

        .fs-62-sm {
            font-size: 62px !important;
        }
    }

    @media (min-width: 768px) {
        .fs-10-md {
            font-size: 10px !important;
        }

        .fs-12-md {
            font-size: 12px !important;
        }

        .fs-14-md {
            font-size: 14px !important;
        }

        .fs-15-md {
            font-size: 15px !important;
        }

        .fs-16-md {
            font-size: 16px !important;
        }

        .fs-18-md {
            font-size: 18px !important;
        }

        .fs-20-md {
            font-size: 20px !important;
        }

        .fs-22-md {
            font-size: 22px !important;
        }

        .fs-28-md {
            font-size: 28px !important;
        }

        .fs-34-md {
            font-size: 34px !important;
        }

        .fs-36-md {
            font-size: 36px !important;
        }

        .fs-48-md {
            font-size: 48px !important;
        }

        .fs-62-md {
            font-size: 62px !important;
        }
    }

    @media (min-width: 992px) {
        .fs-10-lg {
            font-size: 10px !important;
        }

        .fs-12-lg {
            font-size: 12px !important;
        }

        .fs-14-lg {
            font-size: 14px !important;
        }

        .fs-15-lg {
            font-size: 15px !important;
        }

        .fs-16-lg {
            font-size: 16px !important;
        }

        .fs-18-lg {
            font-size: 18px !important;
        }

        .fs-20-lg {
            font-size: 20px !important;
        }

        .fs-22-lg {
            font-size: 22px !important;
        }

        .fs-28-lg {
            font-size: 28px !important;
        }

        .fs-34-lg {
            font-size: 34px !important;
        }

        .fs-36-lg {
            font-size: 36px !important;
        }

        .fs-48-lg {
            font-size: 48px !important;
            }

            .fs-62-lg {
                font-size: 62px !important;
            }
        }

        @media (min-width: 1200px) {
            .fs-10-xl {
                font-size: 10px !important;
            }

            .fs-12-xl {
                font-size: 12px !important;
            }

            .fs-14-xl {
                font-size: 14px !important;
            }

            .fs-15-xl {
                font-size: 15px !important;
            }

            .fs-16-xl {
                font-size: 16px !important;
            }

            .fs-18-xl {
                font-size: 18px !important;
            }

            .fs-20-xl {
                font-size: 20px !important;
            }

            .fs-22-xl {
                font-size: 22px !important;
            }

            .fs-28-xl {
                font-size: 28px !important;
            }

            .fs-34-xl {
                font-size: 34px !important;
            }

            .fs-36-xl {
                font-size: 36px !important;
            }

            .fs-48-xl {
                font-size: 48px !important;
            }

            .fs-62-xl {
                font-size: 62px !important;
            }
        }

        .lh-1 {
            line-height: 1 !important;
        }

        .lh-12 {
            line-height: 12px !important;
        }

        .lh-14 {
            line-height: 14px !important;
        }

        .lh-16 {
            line-height: 16px !important;
        }

        .lh-26 {
            line-height: 26px !important;
        }

        .lh-43 {
            line-height: 43px !important;
        }

        @media (min-width: 576px) {
            .lh-1-sm {
                line-height: 1 !important;
            }

            .lh-12-sm {
                line-height: 12px !important;
            }

            .lh-14-sm {
                line-height: 14px !important;
            }

            .lh-16-sm {
                line-height: 16px !important;
            }

            .lh-26-sm {
                line-height: 26px !important;
            }

            .lh-43-sm {
                line-height: 43px !important;
            }
        }

        @media (min-width: 768px) {
            .lh-1-md {
                line-height: 1 !important;
            }

            .lh-12-md {
                line-height: 12px !important;
            }

            .lh-14-md {
                line-height: 14px !important;
            }

            .lh-16-md {
                line-height: 16px !important;
            }

            .lh-26-md {
                line-height: 26px !important;
            }

            .lh-43-md {
                line-height: 43px !important;
            }
        }

        @media (min-width: 992px) {
            .lh-1-lg {
                line-height: 1 !important;
            }

            .lh-12-lg {
                line-height: 12px !important;
            }

            .lh-14-lg {
                line-height: 14px !important;
            }

            .lh-16-lg {
                line-height: 16px !important;
            }

            .lh-26-lg {
                line-height: 26px !important;
            }

            .lh-43-lg {
                line-height: 43px !important;
            }
        }

        @media (min-width: 1200px) {
            .lh-1-xl {
                line-height: 1 !important;
            }

            .lh-12-xl {
                line-height: 12px !important;
            }

            .lh-14-xl {
                line-height: 14px !important;
            }

            .lh-16-xl {
                line-height: 16px !important;
            }

            .lh-26-xl {
                line-height: 26px !important;
            }

            .lh-43-xl {
                line-height: 43px !important;
            }
        }

        /****************************
****      Main
****************************/
        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-weight: 500;
        }

        .bg-danger {
            background-color: #D87A7F;
        }

        /****************************
****      Helpers
****************************/
        .shadow {
            transition: all 0.3s;
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
        }

        .border-radius-md {
            border-radius: 6px !important;
        }

        .p-3 {
            padding: 15px !important;
        }

        .border-0 {
            border: 0 !important;
        }

        /****************************
****      Cards
****************************/
        .card.s2020 {
            background: #fff;
            transition: all 0.3s;
        }

        .card.s2020 .card-header {
            font-size: 16px;
            padding-bottom: 0;
            background: none;
            border-bottom: 1px solid #f2f2f2;
        }

        .card.s2020 .card-header h1,
        .card.s2020 .card-header h2,
        .card.s2020 .card-header h3,
        .card.s2020 .card-header h4,
        .card.s2020 .card-header h5,
        .card.s2020 .card-header h6 {
            margin-bottom: 0;
            font-size: 16px;
            display: inline-block;
        }

        .card.s2020 .card-header h1 i,
        .card.s2020 .card-header h2 i,
        .card.s2020 .card-header h3 i,
        .card.s2020 .card-header h4 i,
        .card.s2020 .card-header h5 i,
        .card.s2020 .card-header h6 i {
            display: inline-block;
            margin-right: 7px;
            font-size: 14px;
        }

        /****************************
****      Tables
****************************/
        .day-view-entry-list .day-view-entry-label.day-view-entry-label:first-child {
            border-top: 1px solid #ddd;
        }

        .day-view-entry-list .day-view-entry-label.day-view-entry-label:last-child {
            border-bottom: none !important;
        }

        /****************************
****      Nav
****************************/
        .nav-tabs.s2020 {
            border: none;
            padding: 0;
            display: flex;
            overflow: auto;
        }

        .nav-tabs.s2020>li {
            border: none;
            float: none;
            margin-bottom: 0;
        }

        .nav-tabs.s2020>li a.btn {
            padding: 5px 12px;
            background-color: transparent;
            color: #878da5;
            border: none;
            font-weight: 500;
            font-size: 14px;
            display: flex;
            align-items: center;
        }

        .nav-tabs.s2020>li a.btn i {
            font-size: 18px;
        }

        .nav-tabs.s2020>li:hover a.btn {
            background-color: rgba(0, 0, 0, 0.04);
        }

        .nav-tabs.s2020>li.active a.btn {
            padding: 5px 12px;
            background-color: rgba(93, 120, 255, 0.1);
            color: #5d78ff;
            border: none;
            pointer-events: none;
        }

        .nav-tabs.s2020.nav-tabs-success>li.active a.btn {
            background-color: rgba(10, 187, 135, 0.1);
            color: #0abb87;
        }

        .nav-tabs.s2020 .btn-group li a.active {
            padding: 5px 12px;
            background-color: rgba(93, 120, 255, 0.1);
            color: #5d78ff;
            border: none;
            pointer-events: none;
        }

        .nav-tabs.s2020.nav-tabs-success .btn-group li a.active {
            background-color: rgba(10, 187, 135, 0.1);
            color: #0abb87;
        }

        /****************************
****      Badges
****************************/
        .badge.up {
            position: static;
            top: 0;
            min-width: 16px;
            min-height: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /****************************
****      Buttons
****************************/
        .btn.s2020 {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 500;
            border: 0;
            padding: 6px 15px;
            white-space: normal;
            min-height: 34px;
        }

        .btn.s2020 i {
            width: 35px;
            height: 100%;
            line-height: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            top: 0;
            margin: 0;
            font-size: 15px;
        }

        .btn.s2020.btn-md {
            padding-right: 10px;
            padding-left: 10px;
        }

        .btn.s2020.btn-icn i {
            background-color: rgba(0, 0, 0, 0.1);
            position: absolute;
        }

        /****************************
****      Inputs
****************************/
        body .form-control.s2020 {
            padding-left: 15px;
            padding-right: 15px;
            font-size: 14px;
            color: #495057;
        }

        body .form-control.s2020::placeholder {
            color: #8186b5;
        }

        /****************************
****      Input Groups
****************************/
        .input-group.s2020 {
            position: relative;
            display: -ms-flexbox;
            display: flex;
            flex-wrap: wrap;
            align-items: stretch;
            width: 100%;
            border: none;
        }

        .input-group.s2020>.form-control,
        .input-group.s2020>.form-control-plaintext,
        .input-group.s2020>.custom-select,
        .input-group.s2020>.custom-file {
            position: relative;
            flex: 1 1 0%;
            margin-left: 0;
            margin-right: 0;
            min-width: 0;
            margin-bottom: 0;
        }

        .input-group.s2020>.form-control+.form-control,
        .input-group.s2020>.form-control+.custom-select,
        .input-group.s2020>.form-control+.custom-file,
        .input-group.s2020>.form-control-plaintext+.form-control,
        .input-group.s2020>.form-control-plaintext+.custom-select,
        .input-group.s2020>.form-control-plaintext+.custom-file,
        .input-group.s2020>.custom-select+.form-control,
        .input-group.s2020>.custom-select+.custom-select,
        .input-group.s2020>.custom-select+.custom-file,
        .input-group.s2020>.custom-file+.form-control,
        .input-group.s2020>.custom-file+.custom-select,
        .input-group.s2020>.custom-file+.custom-file {
            margin-left: -1px;
        }

        .input-group.s2020>.form-control:focus,
        .input-group.s2020>.custom-select:focus,
        .input-group.s2020>.custom-file .custom-file-input:focus~.custom-file-label {
            z-index: 3;
        }

        .input-group.s2020>.custom-file .custom-file-input:focus {
            z-index: 4;
        }

        .input-group.s2020>.custom-file {
            display: flex;
            align-items: center;
        }

        .input-group-prepend,
        .input-group-append {
            display: flex;
            width: auto;
            font-size: inherit;
        }

        .input-group-prepend .btn,
        .input-group-append .btn {
            position: relative;
            z-index: 2;
        }

        .input-group-prepend .btn:focus,
        .input-group-append .btn:focus {
            z-index: 3;
        }

        .input-group-prepend .btn+.btn,
        .input-group-prepend .btn+.input-group-text,
        .input-group-prepend .input-group-text+.input-group-text,
        .input-group-prepend .input-group-text+.btn,
        .input-group-append .btn+.btn,
        .input-group-append .btn+.input-group-text,
        .input-group-append .input-group-text+.input-group-text,
        .input-group-append .input-group-text+.btn {
            margin-left: -1px;
        }

        .input-group-prepend {
            margin-right: -1px;
        }

        .input-group-append {
            margin-left: -1px;
        }

        /****************************
****      Font Weights
****************************/
        .font-weight-light {
            font-weight: 200 !important;
        }

        .font-weight-regular {
            font-weight: 400 !important;
        }

        .font-weight-medium {
            font-weight: 500 !important;
        }

        .font-weight-semibold {
            font-weight: 600 !important;
        }

        .font-weight-extrabold {
            font-weight: 700 !important;
        }

        /****************************
****      Statuses
****************************/
        .status .status-0 {
            background: #D87A7F !important;
        }

        .status .status-2 {
            background: #0abb87 !important;
        }

        /****************************
****      Buttons
****************************/
        .dropdown.mobile-options .btn-default {
            background: #dbe7f3 !important;
            color: #3a3e63 !important;
            border: none !important;
            font-size: 21px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease-in-out;
        }

        @media (min-width: 768px) {
            .dropdown.mobile-options .btn-default {
                padding: 0;
                min-width: 45px;
                min-height: 45px;
            }
        }

        .dropdown.mobile-options .btn-default:hover {
            background: #bfd4ea !important;
        }

        .dropdown.mobile-options.open .btn-default {
            background: #bfd4ea !important;
        }

        /****************************
****      Dropdowns
****************************/
        .dropdown-menu {
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .dropdown-menu>li>a {
            font-weight: 500;
        }

        /*# sourceMappingURL=common.css.map */

        /*reports page*/

        @media print {
            a[href]:after {
                content: none !important;
            }
        }

        table.report {
            width: 100%;
        }

        @media not print {
            table.report td a {
                text-decoration: underline;
            }

            table.report td a:hover {
                background: #444;
                color: #fff;
            }
        }

        .report table,
        .report table td {
            border-collapse: collapse;
            border: 1px solid #ddd;
            background: #fff;
        }

        table.thickreport td,
        table.thickreport th {
            border: 1px solid #ddd;
        }

        table.thickreport {
            border-right: 1px solid #ddd;
            border-bottom: 1px solid #ddd;
        }

        table.thickreport td.empty-row,
        table.thickreport td.sub-head {
            border: 0px solid #fff;
        }

        table.thickreport td.empty-row {
            border-top: 1px solid #333;
        }

        .actions-bar {
            padding: 2px 0;
            margin: 5px 0;
        }

        .reports-header {
            position: relative;
            padding: 5px 0;
            font-size: 12px;
            line-height: 12px;
            background: #fff;
            border: 1px solid #ddd;
            margin-bottom: 15px;
        }

        #remove_chart {
            position: absolute;
            top: 0;
            right: 0;
            z-index: 99999;
        }

        #FilterDiv {
            display: block !important;
        }

        .report-title-name {
            font-size: 16px;
            font-weight: bold;
        }

        .report table td,
        .report table th {
            padding: 8px;
            vertical-align: top;
        }

        .report table td {
            padding: 3px 8px;
        }

        .report-title-name,
        .report-title-company,
        .report-title-daterange,
        .report-title-description,
        .report-title-address {
            margin-top: 8px;
            text-align: center;
        }

        .report-title-name.s2020,
        .report-title-company.s2020,
        .report-title-daterange.s2020,
        .report-title-description.s2020,
        .report-title-address.s2020 {
            text-align: inherit;
        }

        .report-title-company,
        .report-title-daterange {
            font-size: 12px;
        }

        .report-title-daterange {
            font-size: 12px;
            line-height: 20px;
            width: 90%;
            margin: 7px auto;
        }

        .report-results-head th {
            background: #fafbfc;
            padding: 10px;
            color: #000;
            border: 1px solid #ddd;
            border-collapse: collapse;
        }

        .report .section-title td {
            font-weight: bold;
            padding-top: 18px;
        }

        .report .section-net td {
            font-weight: bold;
            text-transform: uppercase;
            background: #fff;
            border: 1px solid #ddd;
            border-top: 3px double #ddd;
        }

        tr.even-row td,
        tr.even td {
            background: #f1f1f1;
        }

        .subreport {
            margin: 15px 0;
        }

        .report .even td {
            background: #f1f1f1;
        }

        #PaymentChart {
            text-align: center;
        }

        tr.green td {
            color: #008040;
        }

        tr.red td {
            color: #c80000;
        }

        td.green {
            color: #008040;
        }

        td.red {
            color: #c80000;
        }

        .default-options-search {
            clear: both;
        }

        .no-column-borders.report,
        .no-collapse {
            border-collapse: inherit !important;
        }

        .no-column-borders .report-results-head th {
            border: none;
        }

        .no-column-borders.report,
        .no-column-borders.report td {
            border-right: none;
            border-left: none;
            border-bottom: none;
        }

        .report .section-net td {
            border-top: 1px solid #aaa;
            border-bottom: 3px double #aaa !important;
            color: #000;
            background: #f5f5f5;
            border-left-color: #aaa;
        }

        .report .section-net td:first-child {
            border-left: none;
        }

        .sub-head td {
            border-top: none;
            font-size: 15px;
            font-weight: bold;
            color: #333;
        }

        .reports-small-font {
            font-size: 11px;
        }

        .secondary-head td {
            font-weight: bold;
        }

        .report table .indent-td td:first-child {
            padding-left: 19px !important;
        }

        .report.no-collapse td,
        .report.no-collapse th {
            border-right: none;
            border-bottom: none;
            background: #fff;
            padding: 5px;
        }

        .report.no-collapse tr:hover td {
            background: #eee;
        }

        .report .subtotal td {
            border-top: 1px solid #ccc;
            color: #333;
            font-weight: bold;
        }

        td.subtotal {
            border-top: 1px solid #ccc;
            color: #333;
            font-weight: bold;
        }

        .sundry td {
            font-weight: bold;
        }

        .fixed-table-header {
            display: none;
            position: fixed;
            top: 0;
            box-shadow: 0 2px 2px 0 rgba(0, 0, 0, 0.14), 0 1px 5px 0 rgba(0, 0, 0, 0.12),
                0 3px 1px -2px rgba(0, 0, 0, 0.2);
        }

        @media print {
            .fixed-table-header {
                display: none !important;
                visibility: hidden !important;
            }

            #FilterDiv {
                display: none !important;
            }
        }

        .alert-warning {
            font-size: 18px;
        }

        .total_tr_style {
            font-size: 14px;
            font-weight: bold;
        }

        .list-table .report-results-head.total_tr_style th,
        .list-table .report-results-head.total_tr_style td {
            font-weight: 800;
            color: #000;
        }

        .sub_total_tr_style {
            font-size: 14px;
            font-weight: bold;
        }

        .resize-container {
            width: 98%;
        }

        .tdWD {
            width: 50%;
        }

        .section-head {
            /* margin-bottom: 50px; */
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
        }

        .asset_container {
            /* width: 794px; */
            margin: auto;
            margin-top: 20px;
            margin-bottom: 20px;
            background-color: #fff;
        }

        .asset_in_container {
            padding: 25px 70px;
        }

        .eng {
            text-align: left;
        }

        .asset-table th {
            text-align: left;
        }

        .calc {
            margin-top: 40px !important;
        }

        .calc .head {
            text-align: left;
        }

        .asset-table td {
            text-align: left;
        }

        .w_o_table {
            border-collapse: collapse;
            width: 100%;
        }

        .asset-center {
            text-align: center;
        }

        .wid100 {
            width: 100%;
        }

        p {
            line-height: 25px;
        }

        .sec-table {
            margin-top: 10px;
        }

        .asset-table {
            border-collapse: collapse;
            width: 100%;
        }

        .asset-table th {
            background: #e5e5e5;
            border: 1px solid #ddd;
            padding: 5px 6px;
        }

        .asset-table td {
            border: 1px solid #ddd;
            padding: 5px 6px;
        }


        footer {
            bottom: -90px;
            background-color: #fff;
            color: white;
            text-align: center;
            line-height: 35px;
            width: 100%;
        }
    </style>
