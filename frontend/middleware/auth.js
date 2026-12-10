export default function ({ redirect, app , store , route }) {
    if (store.state.login.token ){
        redirect("/"); 
    } 
    
  }
