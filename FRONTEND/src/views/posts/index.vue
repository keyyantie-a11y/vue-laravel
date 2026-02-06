<script setup>

    //import ref and onMounted
    import { ref, onMounted } from 'vue';

    //import api
    import api from '../../api';

    //define state
    const posts = ref([]);

    //method fetchDataPosts
    const fetchDataPosts = async () => {

        //fetch data 
        await api.get('/api/posts')

        .then(response => {

            //set response data to state "posts"
            // If backend returns a paginator object under data, extract items
            if (response.data && response.data.data && response.data.data.data) {
                posts.value = response.data.data.data
            } else if (response.data && response.data.data) {
                posts.value = response.data.data
            } else {
                posts.value = response.data || []
            }

        });
    }

    //run hook "onMounted"
    onMounted(() => {

        //call method "fetchDataPosts"
        fetchDataPosts();
    });

    // delete post
    const deletePost = async (id) => {
        if (!confirm('Are you sure want to delete this post?')) return;

        await api.delete(`/api/posts/${id}`)
        .then(() => {
            fetchDataPosts();
        })
        .catch(() => {
            alert('Failed to delete post');
        });
    }

    // build image url
    const getImageUrl = (image) => {
        if (!image) return '';
        // if already absolute URL, return as-is
        if (image.startsWith('http://') || image.startsWith('https://')) return image;
        // otherwise prefix with backend baseURL (api.defaults.baseURL)
        let base = api.defaults.baseURL || '';
        // remove trailing slash from base and leading slash from image to avoid double slash
        base = base.replace(/\/$/, '');
        const img = image.replace(/^\//, '');
        return base + '/' + img;
    }

</script>

<template>
    <div class="container mt-5 mb-5">
        <div class="row">
            <div class="col-md-12">
                <router-link :to="{ name: 'posts.create' }" class="btn btn-md btn-success rounded shadow border-0 mb-3">ADD NEW POST</router-link>
                <div class="card border-0 rounded shadow">
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead class="bg-dark text-white">
                                <tr>
                                    <th scope="col">Image</th>
                                    <th scope="col">Title</th>
                                    <th scope="col">Content</th>
                                    <th scope="col" style="width:15%">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="posts.length == 0">
                                    <td colspan="4" class="text-center">
                                        <div class="alert alert-danger mb-0">
                                            Data Belum Tersedia!
                                        </div>
                                    </td>
                                </tr>
                                <tr v-else v-for="(post, index) in posts" :key="index">
                                    <td class="text-center">
                                        <img :src="getImageUrl(post.image)" width="200" class="rounded-3"/>
                                    </td>
                                    <td>{{ post.title }}</td>
                                    <td>{{ post.content }}</td>
                                    <td class="text-center">
                                        <router-link :to="{ name: 'posts.edit', params:{id: post.id} }" class="btn btn-sm btn-primary rounded-sm shadow border-0 me-2">EDIT</router-link>
                                        <button @click.prevent="deletePost(post.id)" class="btn btn-sm btn-danger rounded-sm shadow border-0">DELETE</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>