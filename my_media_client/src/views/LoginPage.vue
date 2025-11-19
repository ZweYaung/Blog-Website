<template>
    <div>
        <div class="d-flex justify-content-center py-3 ">
            <p class="btn btn-sm bg-dark text-white" @click="home()">Home</p>
            <p class="btn btn-sm bg-dark text-white ml-3" @click="login()">Login</p>
        </div>

        <div class="container col-5 mb-3 shadow-sm p-5 rounded">
            <div class="">
                <h2 class="offset-5">Login</h2>
                <div class="alert alert-danger alert-dismissible fade show" role="alert" v-if="!userStatus">
                    The credentials do not match!
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Email address</label>
                    <input v-model="userData.email" type="email" class="form-control" id="exampleInputEmail1"
                        aria-describedby="emailHelp" placeholder="Enter email">
                </div>
                <div class="form-group">
                    <label for="exampleInputPassword1">Password</label>
                    <input v-model="userData.password" type="password" class="form-control" id="exampleInputPassword1"
                        placeholder="Password">
                </div>
                <button type="button" @click="accountLogin()" class="btn btn-primary mt-2">Login</button>
            </div>
        </div>
    </div>
</template>

<script src="../js/login.js"></script>
