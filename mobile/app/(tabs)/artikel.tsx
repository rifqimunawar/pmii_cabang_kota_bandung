// app/(tabs)/artikel.tsx
import { View, Text, StyleSheet, ScrollView, TouchableOpacity, TextInput, StatusBar, Image } from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';
import { LinearGradient } from 'expo-linear-gradient';
import { MaterialIcons } from '@expo/vector-icons';
import { useState } from 'react';

// Dummy Data
const articlesData = [
  {
    id: 1,
    title: 'Peran Mahasiswa dalam Membangun Demokrasi Indonesia',
    author: 'Ahmad Fauzi',
    category: 'Politik',
    readTime: 8,
    date: '2024-10-08',
    image: 'https://technoart.id/assets/img/landing/new/digital-signage-thumb.jpg',
    excerpt: 'Mahasiswa memiliki peran strategis sebagai agen perubahan dalam memperkuat demokrasi di Indonesia...',
    views: 1240,
    likes: 89,
  },
  {
    id: 2,
    title: 'Moderasi Beragama di Era Digital',
    author: 'Siti Nurjanah',
    category: 'Keagamaan',
    readTime: 6,
    date: '2024-10-07',
    image: 'https://technoart.id/assets/img/landing/new/digital-signage-thumb.jpg',
    excerpt: 'Di era digital, moderasi beragama menjadi kunci penting dalam menjaga keharmonisan umat beragama...',
    views: 980,
    likes: 67,
  },
  {
    id: 3,
    title: 'Memahami Aswaja An-Nahdliyah dalam Konteks Kekinian',
    author: 'KH. Abdullah Syukri',
    category: 'Keagamaan',
    readTime: 10,
    date: '2024-10-06',
    image: 'https://technoart.id/assets/img/landing/new/digital-signage-thumb.jpg',
    excerpt: 'Ahlussunnah Wal Jamaah An-Nahdliyah memiliki karakteristik yang khas dalam menghadapi tantangan modern...',
    views: 1560,
    likes: 112,
  },
  {
    id: 4,
    title: 'Aktivisme Mahasiswa: Antara Idealisme dan Pragmatisme',
    author: 'Rahma Aulia',
    category: 'Sosial',
    readTime: 7,
    date: '2024-10-05',
    image: 'https://technoart.id/assets/img/landing/new/digital-signage-thumb.jpg',
    excerpt: 'Bagaimana mahasiswa menyeimbangkan idealisme perjuangan dengan realitas pragmatis kehidupan...',
    views: 870,
    likes: 54,
  },
  {
    id: 5,
    title: 'Pendidikan Karakter Berbasis Nilai-Nilai Pesantren',
    author: 'Dr. Muhammad Iqbal',
    category: 'Pendidikan',
    readTime: 9,
    date: '2024-10-04',
    image: 'https://technoart.id/assets/img/landing/new/digital-signage-thumb.jpg',
    excerpt: 'Pesantren sebagai lembaga pendidikan Islam tradisional memiliki peran penting dalam pembentukan karakter...',
    views: 1120,
    likes: 78,
  },
  {
    id: 6,
    title: 'Gerakan Literasi di Kampus: Tantangan dan Solusi',
    author: 'Dewi Lestari',
    category: 'Pendidikan',
    readTime: 5,
    date: '2024-10-03',
    image: 'https://technoart.id/assets/img/landing/new/digital-signage-thumb.jpg',
    excerpt: 'Minat baca mahasiswa yang rendah menjadi tantangan serius dalam dunia pendidikan tinggi...',
    views: 750,
    likes: 45,
  },
  {
    id: 7,
    title: 'Ekonomi Syariah untuk Kesejahteraan Ummat',
    author: 'Prof. Hasan Basri',
    category: 'Ekonomi',
    readTime: 8,
    date: '2024-10-02',
    image: 'https://technoart.id/assets/img/landing/new/digital-signage-thumb.jpg',
    excerpt: 'Sistem ekonomi syariah menawarkan solusi alternatif untuk mencapai kesejahteraan yang adil...',
    views: 1340,
    likes: 92,
  },
  {
    id: 8,
    title: 'Media Sosial dan Tanggung Jawab Kader PMII',
    author: 'Fahmi Rahman',
    category: 'Sosial',
    readTime: 6,
    date: '2024-10-01',
    image: 'https://technoart.id/assets/img/landing/new/digital-signage-thumb.jpg',
    excerpt: 'Kader PMII harus bijak dalam menggunakan media sosial sebagai media dakwah dan penyebaran informasi...',
    views: 920,
    likes: 61,
  },
];

const categories = ['Semua', 'Politik', 'Keagamaan', 'Sosial', 'Pendidikan', 'Ekonomi'];

export default function Artikel() {
  const [searchQuery, setSearchQuery] = useState('');
  const [selectedCategory, setSelectedCategory] = useState('Semua');
  const [viewMode, setViewMode] = useState<'grid' | 'list'>('list');

  const filteredArticles = articlesData.filter(article => {
    const matchesSearch = article.title.toLowerCase().includes(searchQuery.toLowerCase()) ||
                         article.author.toLowerCase().includes(searchQuery.toLowerCase());
    const matchesCategory = selectedCategory === 'Semua' || article.category === selectedCategory;
    return matchesSearch && matchesCategory;
  });

  const formatDate = (dateString: string) => {
    const date = new Date(dateString);
    const options: Intl.DateTimeFormatOptions = { day: 'numeric', month: 'short', year: 'numeric' };
    return date.toLocaleDateString('id-ID', options);
  };

  return (
    <SafeAreaView style={styles.container} edges={['top']}>
      <StatusBar barStyle="light-content" />
      
      {/* Header dengan Gradient */}
      <LinearGradient
        colors={['#1976D2', '#64B5F6']}
        style={styles.header}
      >
        <View style={styles.headerTop}>
          <View>
            <Text style={styles.headerTitle}>Artikel & Opini</Text>
            <Text style={styles.headerSubtitle}>Baca wawasan terkini</Text>
          </View>
          <TouchableOpacity 
            style={styles.viewModeButton}
            onPress={() => setViewMode(viewMode === 'list' ? 'grid' : 'list')}
          >
            <MaterialIcons 
              name={viewMode === 'list' ? 'grid-view' : 'view-list'} 
              size={24} 
              color="#fff" 
            />
          </TouchableOpacity>
        </View>
        
        {/* Search Bar */}
        <View style={styles.searchContainer}>
          <MaterialIcons name="search" size={20} color="#999" style={styles.searchIcon} />
          <TextInput
            style={styles.searchInput}
            placeholder="Cari artikel..."
            placeholderTextColor="#999"
            value={searchQuery}
            onChangeText={setSearchQuery}
          />
          {searchQuery.length > 0 && (
            <TouchableOpacity onPress={() => setSearchQuery('')}>
              <MaterialIcons name="close" size={20} color="#999" />
            </TouchableOpacity>
          )}
        </View>
      </LinearGradient>

      {/* Categories */}
      <ScrollView 
        horizontal 
        showsHorizontalScrollIndicator={false}
        style={styles.categoriesContainer}
        contentContainerStyle={styles.categoriesContent}
      >
        {categories.map((category) => (
          <TouchableOpacity
            key={category}
            style={[
              styles.categoryChip,
              selectedCategory === category && styles.categoryChipActive
            ]}
            onPress={() => setSelectedCategory(category)}
            activeOpacity={0.7}
          >
            <Text style={[
              styles.categoryText,
              selectedCategory === category && styles.categoryTextActive
            ]}>
              {category}
            </Text>
          </TouchableOpacity>
        ))}
      </ScrollView>

      {/* Stats Info */}
      <View style={styles.statsBar}>
        <MaterialIcons name="article" size={18} color="#1976D2" />
        <Text style={styles.statsText}>
          {filteredArticles.length} artikel tersedia
        </Text>
      </View>

      {/* Articles List */}
      <ScrollView 
        style={styles.listContainer}
        showsVerticalScrollIndicator={false}
      >
        {filteredArticles.length > 0 ? (
          viewMode === 'list' ? (
            // List View
            filteredArticles.map((article) => (
              <TouchableOpacity
                key={article.id}
                style={styles.articleCard}
                activeOpacity={0.7}
              >
                <Image
                  source={{ uri: article.image }}
                  style={styles.articleImage}
                />
                <View style={styles.articleContent}>
                  <View style={styles.articleHeader}>
                    <View style={styles.categoryBadge}>
                      <Text style={styles.categoryBadgeText}>{article.category}</Text>
                    </View>
                    <View style={styles.metaInfo}>
                      <MaterialIcons name="access-time" size={12} color="#999" />
                      <Text style={styles.readTime}>{article.readTime} min</Text>
                    </View>
                  </View>
                  
                  <Text style={styles.articleTitle} numberOfLines={2}>
                    {article.title}
                  </Text>
                  
                  <Text style={styles.articleExcerpt} numberOfLines={2}>
                    {article.excerpt}
                  </Text>
                  
                  <View style={styles.articleFooter}>
                    <View style={styles.authorInfo}>
                      <MaterialIcons name="person-outline" size={14} color="#666" />
                      <Text style={styles.authorName}>{article.author}</Text>
                    </View>
                    <Text style={styles.dateText}>{formatDate(article.date)}</Text>
                  </View>
                  
                  <View style={styles.engagement}>
                    <View style={styles.engagementItem}>
                      <MaterialIcons name="visibility" size={16} color="#999" />
                      <Text style={styles.engagementText}>{article.views}</Text>
                    </View>
                    <View style={styles.engagementItem}>
                      <MaterialIcons name="favorite-border" size={16} color="#999" />
                      <Text style={styles.engagementText}>{article.likes}</Text>
                    </View>
                    <TouchableOpacity style={styles.shareButton}>
                      <MaterialIcons name="share" size={16} color="#1976D2" />
                    </TouchableOpacity>
                  </View>
                </View>
              </TouchableOpacity>
            ))
          ) : (
            // Grid View
            <View style={styles.gridContainer}>
              {filteredArticles.map((article) => (
                <TouchableOpacity
                  key={article.id}
                  style={styles.gridCard}
                  activeOpacity={0.7}
                >
                  <Image
                    source={{ uri: article.image }}
                    style={styles.gridImage}
                  />
                  <View style={styles.gridContent}>
                    <View style={styles.gridCategoryBadge}>
                      <Text style={styles.categoryBadgeText}>{article.category}</Text>
                    </View>
                    <Text style={styles.gridTitle} numberOfLines={3}>
                      {article.title}
                    </Text>
                    <View style={styles.gridFooter}>
                      <View style={styles.gridMetaItem}>
                        <MaterialIcons name="access-time" size={12} color="#999" />
                        <Text style={styles.gridMetaText}>{article.readTime} min</Text>
                      </View>
                      <View style={styles.gridMetaItem}>
                        <MaterialIcons name="visibility" size={12} color="#999" />
                        <Text style={styles.gridMetaText}>{article.views}</Text>
                      </View>
                    </View>
                  </View>
                </TouchableOpacity>
              ))}
            </View>
          )
        ) : (
          <View style={styles.emptyState}>
            <MaterialIcons name="article" size={64} color="#ccc" />
            <Text style={styles.emptyText}>Artikel tidak ditemukan</Text>
            <Text style={styles.emptySubtext}>Coba kata kunci lain atau ubah kategori</Text>
          </View>
        )}

        <View style={styles.bottomSpacing} />
      </ScrollView>
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#F5F7FA',
  },
  header: {
    paddingHorizontal: 20,
    paddingTop: 20,
    paddingBottom: 24,
    borderBottomLeftRadius: 30,
    borderBottomRightRadius: 30,
  },
  headerTop: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'flex-start',
    marginBottom: 16,
  },
  headerTitle: {
    color: '#fff',
    fontSize: 24,
    fontWeight: 'bold',
    marginBottom: 4,
  },
  headerSubtitle: {
    color: '#fff',
    fontSize: 14,
    opacity: 0.9,
  },
  viewModeButton: {
    width: 40,
    height: 40,
    borderRadius: 20,
    backgroundColor: 'rgba(255,255,255,0.2)',
    justifyContent: 'center',
    alignItems: 'center',
  },
  searchContainer: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: '#fff',
    borderRadius: 12,
    paddingHorizontal: 16,
    paddingVertical: 12,
  },
  searchIcon: {
    marginRight: 8,
  },
  searchInput: {
    flex: 1,
    fontSize: 15,
    color: '#333',
  },
  categoriesContainer: {
    marginTop: 16,
  },
  categoriesContent: {
    paddingHorizontal: 20,
    gap: 8,
    height:40,
  },
  categoryChip: {
    paddingHorizontal: 16,
    paddingVertical: 8,
    borderRadius: 20,
    backgroundColor: '#fff',
    marginRight: 8,
    borderWidth: 1,
    borderColor: '#E0E0E0',
  },
  categoryChipActive: {
    backgroundColor: '#1976D2',
    borderColor: '#1976D2',
  },
  categoryText: {
    fontSize: 14,
    color: '#666',
    fontWeight: '500',
  },
  categoryTextActive: {
    color: '#fff',
  },
  statsBar: {
    flexDirection: 'row',
    alignItems: 'center',
    paddingHorizontal: 20,
    paddingVertical: 12,
    gap: 8,
    marginTop:-420,
  },
  statsText: {
    fontSize: 13,
    color: '#666',
  },
  listContainer: {
    flex: 1,
    paddingHorizontal: 20,
  },
  articleCard: {
    backgroundColor: '#fff',
    borderRadius: 16,
    marginBottom: 16,
    overflow: 'hidden',
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.05,
    shadowRadius: 8,
    elevation: 3,
  },
  articleImage: {
    width: '100%',
    height: 180,
    backgroundColor: '#E0E0E0',
  },
  articleContent: {
    padding: 16,
  },
  articleHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 8,
  },
  categoryBadge: {
    backgroundColor: '#E3F2FD',
    paddingHorizontal: 10,
    paddingVertical: 4,
    borderRadius: 8,
  },
  categoryBadgeText: {
    fontSize: 11,
    color: '#1976D2',
    fontWeight: '600',
  },
  metaInfo: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 4,
  },
  readTime: {
    fontSize: 12,
    color: '#999',
  },
  articleTitle: {
    fontSize: 18,
    fontWeight: 'bold',
    color: '#333',
    lineHeight: 26,
    marginBottom: 8,
  },
  articleExcerpt: {
    fontSize: 14,
    color: '#666',
    lineHeight: 22,
    marginBottom: 12,
  },
  articleFooter: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    paddingTop: 12,
    borderTopWidth: 1,
    borderTopColor: '#F0F0F0',
    marginBottom: 12,
  },
  authorInfo: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 6,
  },
  authorName: {
    fontSize: 13,
    color: '#666',
    fontWeight: '500',
  },
  dateText: {
    fontSize: 12,
    color: '#999',
  },
  engagement: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 16,
  },
  engagementItem: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 4,
  },
  engagementText: {
    fontSize: 12,
    color: '#999',
  },
  shareButton: {
    marginLeft: 'auto',
    padding: 4,
  },
  gridContainer: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    justifyContent: 'space-between',
  },
  gridCard: {
    width: '48%',
    backgroundColor: '#fff',
    borderRadius: 16,
    marginBottom: 16,
    overflow: 'hidden',
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.05,
    shadowRadius: 8,
    elevation: 3,
  },
  gridImage: {
    width: '100%',
    height: 120,
    backgroundColor: '#E0E0E0',
  },
  gridContent: {
    padding: 12,
  },
  gridCategoryBadge: {
    backgroundColor: '#E3F2FD',
    paddingHorizontal: 8,
    paddingVertical: 3,
    borderRadius: 6,
    alignSelf: 'flex-start',
    marginBottom: 8,
  },
  gridTitle: {
    fontSize: 14,
    fontWeight: 'bold',
    color: '#333',
    lineHeight: 20,
    marginBottom: 8,
  },
  gridFooter: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
  },
  gridMetaItem: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 3,
  },
  gridMetaText: {
    fontSize: 11,
    color: '#999',
  },
  emptyState: {
    alignItems: 'center',
    justifyContent: 'center',
    paddingVertical: 60,
  },
  emptyText: {
    fontSize: 18,
    fontWeight: '600',
    color: '#999',
    marginTop: 16,
  },
  emptySubtext: {
    fontSize: 14,
    color: '#ccc',
    marginTop: 8,
  },
  bottomSpacing: {
    height: 20,
  },
});