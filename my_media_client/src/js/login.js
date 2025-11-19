import axios from "axios";
import { mapGetters } from "vuex";
export default {
    name: 'loginPage',
    data () {
        return {
            userData: {
                email: '',
                password: ''
            },
            userStatus: true
        }
    },
    computed: {
        ...mapGetters(["storageToken", "storageUserData"]),
    },
    methods: {
        home() {
            this.$router.push({
                name: 'home'
            })
        },
        login() {
            this.$router.push({
                name: 'login'
            })
        },
        accountLogin() {
            axios.post('http://127.0.0.1:8000/api/user/login', this.userData).then((response) => {
                if (response.data.token == null) {
                    this.userStatus = false;
                } else {
                    this.userStatus = true;
                    this.userData = {};
                    this.storeUserInfo(response);
                    this.home();
                }
            }).catch((e) => console.log(e));
        },storeUserInfo(response) {
                this.$store.dispatch("setToken", response.data.token);
                this.$store.dispatch("setUserData", response.data.user); 
        }
    }
}