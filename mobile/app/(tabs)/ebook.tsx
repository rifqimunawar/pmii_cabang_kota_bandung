// app/(tabs)/ebook.tsx
import { View, Text, StyleSheet, ScrollView, TouchableOpacity, TextInput, StatusBar, Image } from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';
import { LinearGradient } from 'expo-linear-gradient';
import { MaterialIcons } from '@expo/vector-icons';
import { useState } from 'react';

// Dummy Data
const ebooksData = [
  {
    id: 1,
    title: 'Pedoman Perkaderan PMII',
    author: 'PC PMII Bandung',
    category: 'Perkaderan',
    pages: 120,
    year: 2024,
    cover: 'https://technoart.id/assets/img/landing/new/digital-signage-thumb.jpg',
    description: 'Panduan lengkap perkaderan PMII untuk kader pemula',
  },
  {
    id: 2,
    title: 'Ahlussunnah Wal Jamaah',
    author: 'KH. Ahmad Dahlan',
    category: 'Keagamaan',
    pages: 200,
    year: 2023,
    cover: 'https://technoart.id/assets/img/landing/new/digital-signage-thumb.jpg',
    description: 'Memahami nilai-nilai Ahlussunnah Wal Jamaah',
  },
  {
    id: 3,
    title: 'Sejarah Pergerakan Mahasiswa',
    author: 'Dr. Soekarno',
    category: 'Sejarah',
    pages: 180,
    year: 2024,
    cover: 'https://technoart.id/assets/img/landing/new/digital-signage-thumb.jpg',
    description: 'Perjalanan panjang pergerakan mahasiswa Indonesia',
  },
  {
    id: 4,
    title: 'Kepemimpinan Islam',
    author: 'Prof. Nurcholish Madjid',
    category: 'Kepemimpinan',
    pages: 150,
    year: 2023,
    cover: 'https://technoart.id/assets/img/landing/new/digital-signage-thumb.jpg',
    description: 'Konsep kepemimpinan dalam perspektif Islam',
  },
  {
    id: 5,
    title: 'Fiqih Sosial',
    author: 'KH. Sahal Mahfudh',
    category: 'Keagamaan',
    pages: 220,
    year: 2024,
    cover: 'https://technoart.id/assets/img/landing/new/digital-signage-thumb.jpg',
    description: 'Fiqih dalam konteks sosial kemasyarakatan',
  },
  {
    id: 6,
    title: 'Metode Kajian Ilmiah',
    author: 'Dr. Ahmad Syafii Maarif',
    category: 'Akademik',
    pages: 160,
    year: 2023,
    cover: 'https://technoart.id/assets/img/landing/new/digital-signage-thumb.jpg',
    description: 'Panduan metode kajian dan penelitian ilmiah',
  },
];

const categories = ['Semua', 'Perkaderan', 'Keagamaan', 'Sejarah', 'Kepemimpinan', 'Akademik'];

export default function Ebook() {
  const [searchQuery, setSearchQuery] = useState('');
  const [selectedCategory, setSelectedCategory] = useState('Semua');

  const filteredEbooks = ebooksData.filter(book => {
    const matchesSearch = book.title.toLowerCase().includes(searchQuery.toLowerCase()) ||
                         book.author.toLowerCase().includes(searchQuery.toLowerCase());
    const matchesCategory = selectedCategory === 'Semua' || book.category === selectedCategory;
    return matchesSearch && matchesCategory;
  });

  return (
    <SafeAreaView style={styles.container} edges={['top']}>
      <StatusBar barStyle="light-content" />
      
      {/* Header dengan Gradient */}
      <LinearGradient
        colors={['#1976D2', '#64B5F6']}
        style={styles.header}
      >
        <Text style={styles.headerTitle}>Perpustakaan Digital</Text>
        <Text style={styles.headerSubtitle}>Koleksi E-Book PMII</Text>
        
        {/* Search Bar */}
        <View style={styles.searchContainer}>
          <MaterialIcons name="search" size={20} color="#999" style={styles.searchIcon} />
          <TextInput
            style={styles.searchInput}
            placeholder="Cari judul atau penulis..."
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
        <MaterialIcons name="library-books" size={18} color="#1976D2" />
        <Text style={styles.statsText}>
          Menampilkan {filteredEbooks.length} dari {ebooksData.length} buku
        </Text>
      </View>

      {/* Books List */}
      <ScrollView 
        style={styles.listContainer}
        showsVerticalScrollIndicator={false}
      >
        {filteredEbooks.length > 0 ? (
          filteredEbooks.map((book) => (
            <TouchableOpacity
              key={book.id}
              style={styles.bookCard}
              activeOpacity={0.7}
            >
              <Image
                source={{ uri: book.cover }}
                style={styles.bookCover}
              />
              <View style={styles.bookInfo}>
                <View style={styles.bookHeader}>
                  <Text style={styles.bookTitle} numberOfLines={2}>
                    {book.title}
                  </Text>
                  <View style={styles.categoryBadge}>
                    <Text style={styles.categoryBadgeText}>{book.category}</Text>
                  </View>
                </View>
                <Text style={styles.bookAuthor} numberOfLines={1}>
                  <MaterialIcons name="person-outline" size={14} color="#666" /> {book.author}
                </Text>
                <Text style={styles.bookDescription} numberOfLines={2}>
                  {book.description}
                </Text>
                <View style={styles.bookMeta}>
                  <View style={styles.metaItem}>
                    <MaterialIcons name="description" size={14} color="#999" />
                    <Text style={styles.metaText}>{book.pages} hal</Text>
                  </View>
                  <View style={styles.metaItem}>
                    <MaterialIcons name="calendar-today" size={14} color="#999" />
                    <Text style={styles.metaText}>{book.year}</Text>
                  </View>
                  <View style={styles.downloadButton}>
                    <MaterialIcons name="download" size={16} color="#1976D2" />
                    <Text style={styles.downloadText}>Baca</Text>
                  </View>
                </View>
              </View>
            </TouchableOpacity>
          ))
        ) : (
          <View style={styles.emptyState}>
            <MaterialIcons name="search-off" size={64} color="#ccc" />
            <Text style={styles.emptyText}>Buku tidak ditemukan</Text>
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
    marginBottom: 16,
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
  bookCard: {
    flexDirection: 'row',
    backgroundColor: '#fff',
    borderRadius: 16,
    padding: 12,
    marginBottom: 12,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.05,
    shadowRadius: 8,
    elevation: 3,
  },
  bookCover: {
    width: 80,
    height: 110,
    borderRadius: 8,
    backgroundColor: '#E0E0E0',
  },
  bookInfo: {
    flex: 1,
    marginLeft: 12,
    justifyContent: 'space-between',
  },
  bookHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'flex-start',
    marginBottom: 4,
  },
  bookTitle: {
    flex: 1,
    fontSize: 16,
    fontWeight: 'bold',
    color: '#333',
    lineHeight: 22,
  },
  categoryBadge: {
    backgroundColor: '#E3F2FD',
    paddingHorizontal: 8,
    paddingVertical: 2,
    borderRadius: 8,
    marginLeft: 8,
  },
  categoryBadgeText: {
    fontSize: 10,
    color: '#1976D2',
    fontWeight: '600',
  },
  bookAuthor: {
    fontSize: 13,
    color: '#666',
    marginBottom: 6,
  },
  bookDescription: {
    fontSize: 12,
    color: '#999',
    lineHeight: 18,
    marginBottom: 8,
  },
  bookMeta: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 12,
  },
  metaItem: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 4,
  },
  metaText: {
    fontSize: 12,
    color: '#999',
  },
  downloadButton: {
    flexDirection: 'row',
    alignItems: 'center',
    marginLeft: 'auto',
    backgroundColor: '#E3F2FD',
    paddingHorizontal: 12,
    paddingVertical: 6,
    borderRadius: 8,
    gap: 4,
  },
  downloadText: {
    fontSize: 12,
    color: '#1976D2',
    fontWeight: '600',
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