<template>
  <div class="container mx-auto px-4 py-8">
    <!-- Breadcrumb -->
    <nav class="flex mb-6" aria-label="Breadcrumb">
      <ol class="inline-flex items-center space-x-1 md:space-x-3">
        <li class="inline-flex items-center">
          <router-link to="/" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
              <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
            </svg>
            Home
          </router-link>
        </li>
        <li>
          <div class="flex items-center">
            <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
              <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
            </svg>
            <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Scraped Data</span>
          </div>
        </li>
      </ol>
    </nav>

    <!-- Header -->
    <div class="mb-6">
      <h1 class="text-3xl font-bold text-gray-800 mb-2">Scraped Data</h1>
      <p class="text-gray-600">Competitor data from BBC News and Amazon</p>
    </div>

    <!-- Scraping Controls -->
    <div class="bg-white shadow-md rounded-2xl p-6 mb-6">
      <h2 class="text-xl font-semibold mb-4">Scraping Controls</h2>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <!-- Company Selection -->
        <div>
          <label class="block text-sm font-medium mb-2">Company</label>
          <select v-model="selectedCompany" class="w-full border rounded px-3 py-2">
          <option
            v-for="(company, idx) in companies"
            :key="company.id"
            :value="company.id"
            :selected="selectedCompany === '' && idx === 0"
          >
            {{ company.name }}
          </option>
          </select>
        </div>

        <!-- Source Selection -->
        <div>
          <label class="block text-sm font-medium mb-2">Source</label>
          <select v-model="selectedSource" class="w-full border rounded px-3 py-2">
            <option value="">Select Source</option>
            <option value="bbc.com">BBC News</option>
            <option value="amazon.com">Amazon</option>
            <option value="all">All Sources</option>
          </select>
        </div>

        <!-- Scrape Button -->
        <div class="flex items-end">
          <button
            @click="startScraping"
            :disabled="!selectedCompany || !selectedSource || scraping"
            class="w-full px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            {{ scraping ? 'Scraping...' : 'Start Scraping' }}
          </button>
        </div>
      </div>

      <!-- Scraping Status -->
      <div v-if="scrapingStatus" class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded">
        <p class="text-blue-800">{{ scrapingStatus }}</p>
      </div>
    </div>





    <!-- Scraped Data Lists -->
    <div class="space-y-6">
      <!-- BBC News Section -->
      <div class="bg-white shadow-md rounded-2xl p-6">
        <div class="flex justify-between items-center mb-4">
          <div class="flex items-center space-x-3">
            <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
              <svg class="w-5 h-5 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
              </svg>
            </div>
            <div>
              <h2 class="text-xl font-semibold text-gray-800">BBC News</h2>
              <p class="text-sm text-gray-600">{{ bbcData.length }} articles</p>
            </div>
          </div>
          <div class="flex space-x-2">
            <button
              @click="startScrapingForSource('bbc.com')"
              :disabled="!selectedCompany || scraping"
              class="px-3 py-1 bg-red-600 text-white rounded text-sm hover:bg-red-700 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              {{ scraping && selectedSource === 'bbc.com' ? 'Scraping...' : 'Scrape BBC' }}
            </button>
            <button
              @click="refreshData"
              class="px-3 py-1 bg-gray-500 text-white rounded text-sm hover:bg-gray-600"
            >
              Refresh
            </button>
          </div>
        </div>

        <!-- BBC Loading State -->
        <div v-if="loading && !bbcData.length" class="text-center py-8">
          <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-red-500"></div>
          <p class="mt-2 text-gray-600">Loading BBC articles...</p>
        </div>

        <!-- BBC Data List -->
        <div v-else-if="bbcData.length > 0" class="space-y-4">
          <div v-for="item in bbcData" :key="item.id" class="border border-red-200 rounded-lg p-4 hover:bg-red-50 transition-colors">
            <div class="flex justify-between items-start">
              <div class="flex-1">
                <div class="flex items-center space-x-2 mb-2">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                    BBC News
                  </span>
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                    News
                  </span>
                </div>

                <h3 class="text-lg font-medium text-gray-900 mb-2">
                  <a :href="item.url" target="_blank" class="hover:text-red-600">
                    {{ item.title }}
                  </a>
                </h3>

                <p v-if="item.subtitle" class="text-gray-600 mb-2">{{ item.subtitle }}</p>

                <div class="flex items-center space-x-4 text-sm text-gray-500">
                  <span>
                    Scraped: {{ new Date(item.created_at).toLocaleDateString() }}
                  </span>
                  <span v-if="item.company">
                    Company: {{ item.company.name }}
                  </span>
                </div>
              </div>

              <div class="flex space-x-2 ml-4">
                <button
                  @click="viewItem(item)"
                  class="px-3 py-1 bg-red-500 text-white rounded text-sm hover:bg-red-600"
                >
                  View Article
                </button>
                <button
                  @click="archiveItem(item.id)"
                  class="px-3 py-1 bg-yellow-500 text-white rounded text-sm hover:bg-yellow-600"
                >
                  Archive
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- BBC Empty State -->
        <div v-else class="text-center py-8">
          <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 20 20">
              <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
              <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
            </svg>
          </div>
          <p class="text-gray-500">No BBC articles found. Start scraping to see news here!</p>
        </div>
      </div>

      <!-- Amazon Section -->
      <div class="bg-white shadow-md rounded-2xl p-6">
        <div class="flex justify-between items-center mb-4">
          <div class="flex items-center space-x-3">
            <div class="w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center">
              <svg class="w-5 h-5 text-orange-600" fill="currentColor" viewBox="0 0 20 20">
                <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"></path>
              </svg>
            </div>
            <div>
              <h2 class="text-xl font-semibold text-gray-800">Amazon Products</h2>
              <p class="text-sm text-gray-600">{{ amazonData.length }} products</p>
            </div>
          </div>
          <div class="flex space-x-2">
            <button
              @click="startScrapingForSource('amazon.com')"
              :disabled="!selectedCompany || scraping"
              class="px-3 py-1 bg-orange-600 text-white rounded text-sm hover:bg-orange-700 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              {{ scraping && selectedSource === 'amazon.com' ? 'Scraping...' : 'Scrape Amazon' }}
            </button>
            <button
              @click="refreshData"
              class="px-3 py-1 bg-gray-500 text-white rounded text-sm hover:bg-gray-600"
            >
              Refresh
            </button>
          </div>
        </div>

        <!-- Amazon Loading State -->
        <div v-if="loading && !amazonData.length" class="text-center py-8">
          <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-orange-500"></div>
          <p class="mt-2 text-gray-600">Loading Amazon products...</p>
        </div>

        <!-- Amazon Data List -->
        <div v-else-if="amazonData.length > 0" class="space-y-4">
          <div v-for="item in amazonData" :key="item.id" class="border border-orange-200 rounded-lg p-4 hover:bg-orange-50 transition-colors">
            <div class="flex justify-between items-start">
              <div class="flex-1">
                <div class="flex items-center space-x-2 mb-2">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                    Amazon
                  </span>
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                    Product
                  </span>
                  <span v-if="item.price" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                    {{ item.formatted_price }}
                  </span>
                </div>

                <h3 class="text-lg font-medium text-gray-900 mb-2">
                  <a :href="item.url" target="_blank" class="hover:text-orange-600">
                    {{ item.title }}
                  </a>
                </h3>

                <p v-if="item.description" class="text-gray-600 mb-2">{{ item.description }}</p>

                <div class="flex items-center space-x-4 text-sm text-gray-500">
                  <span v-if="item.published_at">
                    Published: {{ item.formatted_published_at }}
                  </span>
                  <span>
                    Scraped: {{ new Date(item.created_at).toLocaleDateString() }}
                  </span>
                  <span v-if="item.company">
                    Company: {{ item.company.name }}
                  </span>
                </div>
              </div>

              <div class="flex space-x-2 ml-4">
                <button
                  @click="viewItem(item)"
                  class="px-3 py-1 bg-orange-500 text-white rounded text-sm hover:bg-orange-600"
                >
                  View Product
                </button>
                <button
                  @click="archiveItem(item.id)"
                  class="px-3 py-1 bg-yellow-500 text-white rounded text-sm hover:bg-yellow-600"
                >
                  Archive
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Amazon Empty State -->
        <div v-else class="text-center py-8">
          <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-orange-600" fill="currentColor" viewBox="0 0 20 20">
              <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"></path>
            </svg>
          </div>
          <p class="text-gray-500">No Amazon products found. Start scraping to see products here!</p>
        </div>
      </div>

      <!-- Error State -->
      <div v-if="error" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
        {{ error }}
      </div>

      <!-- Pagination -->
      <div v-if="pagination" class="mt-6 flex justify-center">
        <nav class="flex space-x-2">
          <button
            v-for="page in pagination.links"
            :key="page.label"
            @click="loadPage(page.url)"
            :disabled="!page.url"
            :class="[
              'px-3 py-2 rounded text-sm',
              page.active
                ? 'bg-blue-500 text-white'
                : 'bg-gray-200 text-gray-700 hover:bg-gray-300',
              !page.url ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer'
            ]"
            v-html="page.label"
          ></button>
        </nav>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  name: 'ScrapedDataList',
  data() {
    return {
      scrapedData: [],
      companies: [],
      loading: false,
      error: null,
      scraping: false,
      scrapingStatus: '',
      selectedCompany: '',
      selectedSource: '',
      statistics: null,
      pagination: null,
      filters: {
        search: '',
        source_site: '',
        category: ''
      }
    };
  },
  computed: {
    bbcData() {
      return this.scrapedData.filter(item => item.source_site === 'bbc.com');
    },
    amazonData() {
      return this.scrapedData.filter(item => item.source_site === 'amazon.com');
    }
  },
  mounted() {
    this.fetchCompanies();
    this.fetchData();
    this.fetchStatistics();
  },
  methods: {
    async fetchCompanies() {
      try {
        const response = await axios.get('/api/companies');
        this.companies = response.data;
        this.selectedCompany = this.companies[0].id;
      } catch (error) {
        console.error('Error fetching companies:', error);
      }
    },
    async fetchData() {
      this.loading = true;
      this.error = null;

      try {
        const params = new URLSearchParams();

        if (this.filters.search) params.append('search', this.filters.search);
        if (this.filters.source_site) params.append('source_site', this.filters.source_site);
        if (this.filters.category) params.append('category', this.filters.category);

        const response = await axios.get(`/api/scraped-data?${params.toString()}`);
        this.scrapedData = response.data.data;
        this.pagination = response.data;
      } catch (error) {
        this.error = 'Failed to fetch scraped data';
        console.error('Error fetching scraped data:', error);
      } finally {
        this.loading = false;
      }
    },
    async fetchStatistics() {
      try {
        const response = await axios.get('/api/scraped-data/statistics');
        this.statistics = response.data;
      } catch (error) {
        console.error('Error fetching statistics:', error);
      }
    },
    async startScraping() {
      if (!this.selectedCompany || !this.selectedSource) return;

      this.scraping = true;
      this.scrapingStatus = 'Starting scraping process...';

      try {
        const response = await axios.post('/api/scraped-data/start-scraping', {
          company_id: this.selectedCompany,
          source_site: this.selectedSource,
          async: true
        });

        this.scrapingStatus = response.data.message;

        // Refresh data after a short delay
        setTimeout(() => {
          this.fetchData();
          this.fetchStatistics();
        }, 2000);

      } catch (error) {
        this.scrapingStatus = 'Failed to start scraping: ' + (error.response?.data?.message || error.message);
        console.error('Error starting scraping:', error);
      } finally {
        this.scraping = false;
        setTimeout(() => {
          this.scrapingStatus = '';
        }, 5000);
      }
    },
    async startScrapingForSource(source) {
      if (!this.selectedCompany) {
        alert('Please select a company first');
        return;
      }

      this.selectedSource = source;
      this.scraping = true;
      this.scrapingStatus = `Starting scraping process for ${source}...`;

      try {
        const response = await axios.post('/api/scraped-data/start-scraping', {
          company_id: this.selectedCompany,
          source_site: source,
          async: true
        });

        this.scrapingStatus = response.data.message;

        // Refresh data after a short delay
        setTimeout(() => {
          this.fetchData();
          this.fetchStatistics();
        }, 2000);

      } catch (error) {
        this.scrapingStatus = 'Failed to start scraping: ' + (error.response?.data?.message || error.message);
        console.error('Error starting scraping:', error);
      } finally {
        this.scraping = false;
        setTimeout(() => {
          this.scrapingStatus = '';
        }, 5000);
      }
    },
    applyFilters() {
      this.fetchData();
    },
    refreshData() {
      this.fetchData();
      this.fetchStatistics();
    },
    loadPage(url) {
      if (!url) return;

      this.loading = true;
      axios.get(url)
        .then(response => {
          this.scrapedData = response.data.data;
          this.pagination = response.data;
        })
        .catch(error => {
          this.error = 'Failed to load page';
          console.error('Error loading page:', error);
        })
        .finally(() => {
          this.loading = false;
        });
    },
    viewItem(item) {
      // Open item URL in new tab
      window.open(item.url, '_blank');
    },
    async archiveItem(id) {
      if (confirm('Are you sure you want to archive this item?')) {
        try {
          await axios.post(`/api/scraped-data/${id}/archive`);
          this.fetchData();
          this.fetchStatistics();
        } catch (error) {
          console.error('Error archiving item:', error);
        }
      }
    },
    getSourceBadgeClass(source) {
      return {
        'bg-red-100 text-red-800': source === 'bbc.com',
        'bg-orange-100 text-orange-800': source === 'amazon.com'
      };
    }
  }
};
</script>
