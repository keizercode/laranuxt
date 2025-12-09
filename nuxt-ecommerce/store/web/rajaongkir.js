//state
export const state = () => ({
  //provinces
  provinces: [],

  //cities
  cities: [],

  districts: [],

  //costs ongkir
  costs: [],
});

//mutations
export const mutations = {
  //mutation "SET_PROVINCES_DATA"
  SET_PROVINCES_DATA(state, payload) {
    //set value state "provinces"
    state.provinces = payload;
  },

  //mutation "SET_CITIES_DATA"
  SET_CITIES_DATA(state, payload) {
    //set value state "cities"
    state.cities = payload;
  },

  SET_DISTRICTS_DATA(state, payload) {
    state.districts = payload;
  },

  //mutation "SET_COSTS_DATA"
  SET_COSTS_DATA(state, payload) {
    //set value state "costs"
    state.costs = payload;
  },
};

//actions
export const actions = {
  //get provinces data
  getProvincesData({ commit }) {
    //set promise
    return new Promise((resolve, reject) => {
      //fetching Rest API "/api/web/rajaongkir/provinces" with method "GET"
      this.$axios
        .get("/api/web/rajaongkir/provinces")

        //success
        .then((response) => {
          //commit ti mutation "SET_PROVINCES_DATA"
          commit("SET_PROVINCES_DATA", response.data.data);

          //resolve promise
          resolve();
        });
    });
  },

  //get cities data
  getCitiesData({ commit }, payload) {
    //set promise
    return new Promise((resolve, reject) => {
      //fetching Rest API "/api/web/rajaongkir/cities" with method "POST"
      this.$axios
        .post("/api/web/rajaongkir/cities", payload)

        //success
        .then((response) => {
          //commit ti mutation "SET_CITIES_DATA"
          commit("SET_CITIES_DATA", response.data.data);

          //resolve promise
          resolve();
        });
    });
  },

  getDistrictsData({ commit }, payload) {
    return this.$axios
      .post("/api/web/rajaongkir/districts", payload)
      .then((res) => {
        commit("SET_DISTRICTS_DATA", res.data.data);
      })
      .catch((err) => {
        console.error(err);
      });
  },

  //getOngkirData
  //   getOngkirData({ commit }, payload) {
  //     //set promise
  //     return new Promise((resolve, reject) => {
  //       //fetching Rest API "/api/web/rajaongkir/checkOngkir" with method "POST"
  //       this.$axios
  //         .post("/api/web/rajaongkir/checkOngkir", payload)

  //         //success
  //         .then((res) => {
  //           //commit ti mutation "SET_COSTS_DATA"
  //           commit("SET_COSTS_DATA", res.data.rajaongkir.results[0].costs);

  //           //resolve promise
  //           resolve();
  //         });
  //     });
  //   },
  getOngkirData({ commit }, payload) {
    return this.$axios
      .post("/api/web/rajaongkir/checkOngkir", payload)
      .then((res) => {
        // ambil data: array of services
        commit("SET_COSTS_DATA", res.data.data);
      })
      .catch((err) => {
        console.error(err);
      });
  },
};
