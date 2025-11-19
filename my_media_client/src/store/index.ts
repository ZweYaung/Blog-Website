import { createStore } from 'vuex'

export default createStore({
  state: {
    userData : {},
    token : ''
  },
  getters: {
    storageToken: state => state.token, //get
    storageUserData: state => state.userData
  },
  mutations: {
  },
  actions: {
    setToken: ({ state }, value) => state.token = value, //set
    setUserData: ({ state },value) => state.userData = value
  },
  modules: {
  }
})
