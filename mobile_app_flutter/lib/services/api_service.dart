import 'dart:convert';
import 'dart:io';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import '../utils/api_config.dart';

class ApiService {
  static Future<String?> _getToken() async {
    final prefs = await SharedPreferences.getInstance();
    return prefs.getString('auth_token');
  }

  static Map<String, String> _headers({String? token, bool isMultipart = false}) {
    final headers = <String, String>{
      'Accept': 'application/json',
    };
    if (token != null) {
      headers['Authorization'] = 'Bearer $token';
    }
    if (!isMultipart) {
      headers['Content-Type'] = 'application/json';
    }
    return headers;
  }

  // ==================== GET ====================
  static Future<Map<String, dynamic>> get(String endpoint, {bool requireAuth = false}) async {
    try {
      String? token;
      if (requireAuth) token = await _getToken();

      final uri = Uri.parse('${ApiConfig.baseUrl}$endpoint');
      final response = await http
          .get(uri, headers: _headers(token: token))
          .timeout(ApiConfig.timeoutDuration);

      return _handleResponse(response);
    } on SocketException {
      return {'success': false, 'message': 'Tidak ada koneksi internet'};
    } catch (e) {
      return {'success': false, 'message': 'Terjadi kesalahan: ${e.toString()}'};
    }
  }

  // ==================== POST (JSON) ====================
  static Future<Map<String, dynamic>> post(
    String endpoint,
    Map<String, dynamic> body, {
    bool requireAuth = false,
  }) async {
    try {
      String? token;
      if (requireAuth) token = await _getToken();

      final uri = Uri.parse('${ApiConfig.baseUrl}$endpoint');
      final response = await http
          .post(uri, headers: _headers(token: token), body: jsonEncode(body))
          .timeout(ApiConfig.timeoutDuration);

      return _handleResponse(response);
    } on SocketException {
      return {'success': false, 'message': 'Tidak ada koneksi internet'};
    } catch (e) {
      return {'success': false, 'message': 'Terjadi kesalahan: ${e.toString()}'};
    }
  }

  // ==================== PUT ====================
  static Future<Map<String, dynamic>> put(
    String endpoint,
    Map<String, dynamic> body, {
    bool requireAuth = false,
  }) async {
    try {
      String? token;
      if (requireAuth) token = await _getToken();

      final uri = Uri.parse('${ApiConfig.baseUrl}$endpoint');
      final response = await http
          .put(uri, headers: _headers(token: token), body: jsonEncode(body))
          .timeout(ApiConfig.timeoutDuration);

      return _handleResponse(response);
    } on SocketException {
      return {'success': false, 'message': 'Tidak ada koneksi internet'};
    } catch (e) {
      return {'success': false, 'message': 'Terjadi kesalahan: ${e.toString()}'};
    }
  }

  // ==================== MULTIPART (for file uploads) ====================
  static Future<Map<String, dynamic>> postMultipart(
    String endpoint,
    Map<String, String> fields, {
    Map<String, File>? files,
    bool requireAuth = false,
  }) async {
    try {
      String? token;
      if (requireAuth) token = await _getToken();

      final uri = Uri.parse('${ApiConfig.baseUrl}$endpoint');
      final request = http.MultipartRequest('POST', uri);
      request.headers.addAll(_headers(token: token, isMultipart: true));
      request.fields.addAll(fields);

      if (files != null) {
        for (final entry in files.entries) {
          request.files.add(await http.MultipartFile.fromPath(entry.key, entry.value.path));
        }
      }

      final streamedResponse = await request.send().timeout(const Duration(seconds: 60));
      final response = await http.Response.fromStream(streamedResponse);
      return _handleResponse(response);
    } on SocketException {
      return {'success': false, 'message': 'Tidak ada koneksi internet'};
    } catch (e) {
      return {'success': false, 'message': 'Terjadi kesalahan: ${e.toString()}'};
    }
  }

  // ==================== HANDLE RESPONSE ====================
  static Map<String, dynamic> _handleResponse(http.Response response) {
    try {
      final body = jsonDecode(response.body) as Map<String, dynamic>;
      if (response.statusCode >= 200 && response.statusCode < 300) {
        return body;
      } else {
        return {
          'success': false,
          'message': body['message'] ?? 'Terjadi kesalahan server (${response.statusCode})',
          'errors': body['errors'],
        };
      }
    } catch (_) {
      return {
        'success': false,
        'message': 'Respons server tidak valid (${response.statusCode})',
      };
    }
  }
}
